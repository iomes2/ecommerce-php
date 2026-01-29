<!-- Use this file to provide workspace-specific custom instructions to Copilot. For more details, visit https://code.visualstudio.com/docs/copilot/copilot-customization#_use-a-githubcopilotinstructionsmd-file -->

- [x] Verify that the copilot-instructions.md file in the .github directory is created. ✅ **Completed**

- [x] Clarify Project Requirements ✅ **Completed**
      **Requirements Defined**: E-commerce fullstack application with Laravel backend, Vue.js frontend, SQL Server database, JWT auth, and Docker orchestration

- [x] Scaffold the Project ✅ **Completed**

- [x] Customize the Project ✅ **Completed**
      **Authentication System**: Complete user registration, login, logout with JWT tokens
      **Cart System**: Full CRUD operations for shopping cart
      **Order System**: Order creation and management functionality

- [x] Install Required Extensions ✅ **Completed**

- [x] Compile the Project ✅ **Completed**

- [x] Create and Run Task ✅ **Completed**

- [x] Launch the Project ✅ **Completed**

- [x] Ensure Documentation is Complete ✅ **Completed**
      **Documentation**: - Authentication guide in docs/IMPLEMENTACAO_AUTENTICACAO.md - Address management guide in docs/IMPLEMENTACAO_ENDERECOS.md

## Project Information

**Project Type**: Fullstack E-commerce Application
**Backend**: Laravel (PHP) with JWT Authentication
**Frontend**: Vue.js SPA with Tailwind CSS
**Database**: SQL Server in Docker Container
**Features**:

- Complete user authentication (register, login, logout)
- Shopping cart with real-time updates
- Order management system
- Product catalog with CRUD operations
- Admin panel for management
- Address management with ViaCEP integration
- Saved addresses for checkout

## Recent Implementation (✅ COMPLETED)

### Authentication System

- ✅ User registration with validation
- ✅ Login/logout with JWT tokens
- ✅ Token refresh functionality
- ✅ Protected routes with middleware
- ✅ Global authentication state management

### Address Management System

- ✅ CRUD operations for user addresses
- ✅ Set default address functionality
- ✅ ViaCEP integration for automatic address lookup
- ✅ Address selection in checkout
- ✅ Option to save new addresses during checkout
- ✅ Link addresses to orders

### Frontend Components

- ✅ `LoginForm.vue` - User login interface
- ✅ `RegisterForm.vue` - User registration interface
- ✅ `CartDrawer.vue` - Shopping cart sidebar
- ✅ `AddressForm.vue` - Address form with ViaCEP integration
- ✅ `AddressList.vue` - Display and manage saved addresses
- ✅ `AddressSelector.vue` - Select or create address in checkout
- ✅ Updated Header with auth state and cart counter
- ✅ Updated Profile with address management
- ✅ Updated Checkout with address integration

### Backend Controllers

- ✅ `AuthController.php` - Complete authentication logic
- ✅ `CartController.php` - Full CRUD for cart items with stock validation
- ✅ `OrderController.php` - Order creation with address support (saved or new)
- ✅ `AddressController.php` - Full CRUD for addresses

### Composables

- ✅ `useAuth.ts` - Authentication state and methods
- ✅ `useCart.ts` - Cart state and operations
- ✅ `useAddress.ts` - Address state and operations

### Routes

- ✅ `/login` - Login page
- ✅ `/cadastro` - Registration page
- ✅ `/perfil` - Profile page with address management
- ✅ `/checkout` - Checkout with address selection
- ✅ All API routes properly configured with auth middleware

## How to Test

1. **Start containers**: `docker-compose up -d`
2. **Backend**: http://localhost:8000
3. **Frontend**: http://localhost:5173
4. **Register**: Go to /cadastro and create account
5. **Login**: Go to /login with your credentials
6. **Shop**: Add products to cart and create orders

See full documentation in `docs/IMPLEMENTACAO_AUTENTICACAO.md`
