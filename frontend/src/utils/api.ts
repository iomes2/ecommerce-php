const API_URL = "http://localhost:8000/api";

interface FetchOptions extends RequestInit {
  headers?: Record<string, string>;
}

let isRefreshing = false;
let refreshSubscribers: ((token: string) => void)[] = [];

const subscribeTokenRefresh = (callback: (token: string) => void) => {
  refreshSubscribers.push(callback);
};

const onTokenRefreshed = (token: string) => {
  refreshSubscribers.forEach((callback) => callback(token));
  refreshSubscribers = [];
};


const refreshAuthToken = async (): Promise<string | null> => {
  const token = localStorage.getItem("auth_token");
  if (!token) return null;

  try {
    console.log("🔄 Attempting to refresh token...");
    const response = await fetch(`${API_URL}/auth/refresh`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
        Authorization: `Bearer ${token}`,
      },
    });

    const data = await response.json();

    if (data.success && data.data) {
      const newToken = data.data.token;
      const user = data.data.user;

      localStorage.setItem("auth_token", newToken);
      localStorage.setItem("auth_user", JSON.stringify(user));

      console.log("✅ Token refreshed successfully");
      return newToken;
    }

    console.warn("⚠️ Token refresh failed:", data.message);
    return null;
  } catch (error) {
    console.error("❌ Error refreshing token:", error);
    return null;
  }
};


export async function authenticatedFetch(
  url: string,
  token: string,
  options: FetchOptions = {}
): Promise<Response> {
  const headers = {
    Authorization: `Bearer ${token}`,
    Accept: "application/json",
    ...options.headers,
  };

  let response = await fetch(url, {
    ...options,
    headers,
  });

  if (response.status === 401) {
    console.warn("🔒 Received 401 - attempting token refresh...");

    if (!isRefreshing) {
      isRefreshing = true;
      const newToken = await refreshAuthToken();

      if (newToken) {
        isRefreshing = false;
        onTokenRefreshed(newToken);

        const newHeaders = {
          ...headers,
          Authorization: `Bearer ${newToken}`,
        };

        response = await fetch(url, {
          ...options,
          headers: newHeaders,
        });

        console.log("✅ Request retried with new token");
      } else {
        isRefreshing = false;

        console.error("❌ Token refresh failed - logging out");
        localStorage.removeItem("auth_token");
        localStorage.removeItem("auth_user");
        localStorage.removeItem("admin_token");
        localStorage.removeItem("admin_user");

        alert("Sessão expirada. Por favor, faça login novamente.");
        window.location.href = "/login?expired=true";

        throw new Error("Authentication failed");
      }
    } else {
      console.log("⏳ Waiting for token refresh...");
      const newToken = await new Promise<string>((resolve) => {
        subscribeTokenRefresh(resolve);
      });

      const newHeaders = {
        ...headers,
        Authorization: `Bearer ${newToken}`,
      };

      response = await fetch(url, {
        ...options,
        headers: newHeaders,
      });

      console.log("✅ Request retried after waiting for token refresh");
    }
  }

  return response;
}


export async function authenticatedFetchJson(
  url: string,
  token: string,
  options: FetchOptions = {}
): Promise<any> {
  const response = await authenticatedFetch(url, token, options);

  if (!response.ok) {
    throw new Error(`HTTP error! status: ${response.status}`);
  }

  return await response.json();
}


export async function validateToken(token: string): Promise<any | null> {
  try {
    const response = await fetch(`${API_URL}/auth/me`, {
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: "application/json",
      },
    });

    if (response.ok) {
      const data = await response.json();
      return data.success ? data.data : null;
    }

    return null;
  } catch (error) {
    console.error("Error validating token:", error);
    return null;
  }
}


const apiWrapper = {
  async get(url: string, config?: any) {
    const token = localStorage.getItem("auth_token");
    if (!token) throw new Error("No token found");

    const response = await authenticatedFetch(`${API_URL}${url}`, token, {
      method: "GET",
      ...config,
    });

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    return { data: await response.json() };
  },

  async post(url: string, data?: any, config?: any) {
    const token = localStorage.getItem("auth_token");
    if (!token) throw new Error("No token found");

    const response = await authenticatedFetch(`${API_URL}${url}`, token, {
      method: "POST",
      body: JSON.stringify(data),
      ...config,
    });

    if (!response.ok) {
      const errorData = await response.json().catch(() => ({}));
      const error: any = new Error(`HTTP error! status: ${response.status}`);
      error.response = { status: response.status, data: errorData };
      throw error;
    }

    return { data: await response.json() };
  },

  async put(url: string, data?: any, config?: any) {
    const token = localStorage.getItem("auth_token");
    if (!token) throw new Error("No token found");

    const response = await authenticatedFetch(`${API_URL}${url}`, token, {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(data),
      ...config,
    });

    if (!response.ok) {
      const errorData = await response.json().catch(() => ({}));
      const error: any = new Error(`HTTP error! status: ${response.status}`);
      error.response = { status: response.status, data: errorData };
      throw error;
    }

    return { data: await response.json() };
  },

  async delete(url: string, config?: any) {
    const token = localStorage.getItem("auth_token");
    if (!token) throw new Error("No token found");

    const response = await authenticatedFetch(`${API_URL}${url}`, token, {
      method: "DELETE",
      ...config,
    });

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    return { data: await response.json() };
  },
};

export default apiWrapper;
