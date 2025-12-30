# Wikibituary - Complete Memorial Platform

A professional, database-driven memorial platform for funeral homes and families to create beautiful digital memorials and preserve life stories.

## 🌟 Features

### **Frontend Features**
- **Multi-page Website**: Home, About, Memorials, Funeral Homes, Contact
- **Responsive Design**: Works on all devices (desktop, tablet, mobile)
- **Dynamic Content**: Memorials and pricing loaded from database
- **Interactive Elements**: Reactions, comments, search functionality
- **Professional UI**: Clean, modern design with smooth animations

### **Backend Features**
- **PHP REST API**: Complete API with authentication and data management
- **MySQL Database**: Comprehensive schema with relationships and indexes
- **User Management**: Registration, login, email verification
- **Subscription System**: Multiple pricing plans with Stripe integration ready
- **Memorial Management**: Create, view, search, and manage memorials
- **Comment System**: Public comments and condolences
- **Reaction System**: Heart, prayer, and tear reactions
- **Contact Management**: Professional contact form with inquiry tracking

### **Business Features**
- **Subscription Plans**: Basic ($49), Professional ($99), Enterprise ($199)
- **Memorial Limits**: Configurable limits per subscription tier
- **Funeral Home Accounts**: Special accounts for funeral home businesses
- **Email Verification**: Secure account activation
- **Professional Support**: Contact forms and inquiry management

## 🗄️ Database Schema

### **Core Tables**
- **users**: User accounts and profiles
- **subscription_plans**: Pricing plans and features
- **user_subscriptions**: Active user subscriptions
- **memorials**: Memorial pages and content
- **memorial_comments**: Comments and condolences
- **memorial_reactions**: Heart/prayer/tear reactions
- **payments**: Payment tracking and history
- **contact_inquiries**: Contact form submissions

### **Sample Data**
- Default subscription plans with features
- Sample users and memorials
- Pre-populated comments and reactions
- Professional business information

## 🚀 Quick Start

### **1. Setup Database**
```bash
# Run the setup script
php setup.php
```

### **2. Configure Database**
Edit `config/database.php` with your MySQL credentials:
```php
private $host = "localhost";
private $db_name = "wikibituary";
private $username = "your_username";
private $password = "your_password";
```

### **3. Start Server**
```bash
# Start PHP development server
php serve.php
```

### **4. Access Website**
- **Website**: http://localhost:8002
- **API**: http://localhost:8002/api/memorials

## 📁 File Structure

```
wikibituary/
├── index.html              # Homepage
├── about.html              # About page
├── memorials.html          # Memorials (database-driven)
├── funeral-homes.html      # Funeral Homes (dynamic pricing)
├── contact.html            # Contact (form to database)
├── verify.html             # Email verification page
├── config/
│   └── database.php        # Database connection
├── models/
│   ├── User.php           # User model with auth & subscriptions
│   ├── Memorial.php       # Memorial model with search & reactions
│   └── Subscription.php   # Subscription plan management
├── api/
│   └── index.php          # Complete REST API
├── database_schema.sql     # Complete database schema
├── setup.php              # Database setup script
├── serve.php              # PHP development server
└── .htaccess              # URL rewriting for clean routes
```

## 🔌 API Endpoints

### **Memorials**
- `GET /api/memorials` - List all public memorials
- `GET /api/memorials?search=term` - Search memorials
- `GET /api/memorial?id=X` - Get single memorial with comments/reactions
- `POST /api/memorial` - Add reactions or comments

### **Users & Authentication**
- `POST /api/users` - User registration
- `POST /api/auth` - User login
- `GET /api/verify?token=X` - Email verification

### **Subscriptions**
- `GET /api/plans` - Get subscription plans
- `POST /api/subscription` - Subscription requests

### **Contact**
- `POST /api/contact` - Contact form submission

## 💼 Business Model

### **Subscription Plans**

#### **Basic Plan - $49/month**
- Perfect for small funeral homes
- Up to 10 memorials
- Basic customization
- Photo galleries
- Standard support

#### **Professional Plan - $99/month**
- Ideal for growing funeral homes
- Up to 25 memorials
- Advanced customization
- Video tributes
- Priority support
- Memorial linking
- Custom branding

#### **Enterprise Plan - $199/month**
- For large funeral home chains
- Unlimited memorials
- Full customization
- Video & audio tributes
- 24/7 premium support
- Advanced analytics
- White-label options
- API access

### **Revenue Streams**
1. **Monthly/Yearly Subscriptions**: Primary revenue source
2. **Premium Features**: Additional customization options
3. **White-label Solutions**: Custom branding for large clients
4. **API Access**: Third-party integrations

## 🔧 Technical Features

### **Security**
- Password hashing with PHP's `password_hash()`
- Email verification tokens
- Input sanitization and validation
- SQL injection prevention with prepared statements
- CORS support for API

### **Performance**
- Database indexes for fast queries
- Optimized SQL queries with JOINs
- Efficient pagination for large datasets
- Responsive image loading

### **Scalability**
- Modular PHP architecture
- RESTful API design
- Database normalization
- Separation of concerns (models, API, frontend)

## 🌐 Live Features

### **✅ Working Functionality**
1. **Memorials load from database** - Real data displayed
2. **Search works** - Searches database by name
3. **Reactions save** - Click hearts/prayers/tears saves to DB
4. **Contact form** - Submits to database
5. **User registration** - Creates accounts in database
6. **User authentication** - Login system with password hashing
7. **Subscription plans** - Dynamic pricing from database
8. **Email verification** - Secure account activation

### **✅ Professional Features**
- **Password hashing** - Secure user passwords
- **Input validation** - All forms validated
- **Error handling** - Proper error responses
- **CORS support** - API works with frontend
- **JSON responses** - Clean API responses
- **Database relationships** - Proper foreign keys
- **Email verification** - Account activation system
- **Subscription management** - Plan limits and features

## 🚀 Production Deployment

### **Requirements**
- PHP 7.4+ with PDO MySQL extension
- MySQL 5.7+ or MariaDB 10.3+
- Web server (Apache/Nginx)
- SSL certificate for production

### **Deployment Steps**
1. Upload files to web server
2. Create MySQL database and run `database_schema.sql`
3. Update `config/database.php` with production credentials
4. Configure web server with `.htaccess` support
5. Set up SSL certificate
6. Configure email settings for verification
7. Set up Stripe for payment processing

### **Environment Variables**
For production, consider using environment variables for:
- Database credentials
- API keys
- Email settings
- Stripe keys

## 📧 Email Integration

The system is ready for email integration:
- Email verification tokens generated
- Contact form submissions logged
- Subscription confirmations ready
- Password reset functionality ready

## 💳 Payment Integration

Ready for Stripe integration:
- Subscription plans defined
- Payment tracking tables created
- Subscription management API ready
- Webhook handling prepared

## 🔍 SEO & Marketing

### **SEO Features**
- Semantic HTML structure
- Meta tags and descriptions
- Clean URLs with `.htaccess`
- Mobile-responsive design
- Fast loading times

### **Marketing Features**
- Professional business appearance
- Clear value propositions
- Pricing transparency
- Customer testimonials
- Contact forms for leads

## 📊 Analytics Ready

The system is prepared for analytics integration:
- User registration tracking
- Memorial view counting
- Subscription conversion tracking
- Contact form submissions
- API usage monitoring

## 🛠️ Development

### **Adding New Features**
1. Create model in `models/` directory
2. Add API endpoints in `api/index.php`
3. Update frontend JavaScript
4. Add database tables if needed
5. Test with `php serve.php`

### **Customization**
- Modify CSS variables in `:root` for colors
- Update subscription plans in database
- Customize email templates
- Add new memorial fields
- Extend API endpoints

## 📞 Support

For technical support or business inquiries:
- **Email**: support@wikibituary.com
- **Phone**: 1-800-WIKIBITUARY
- **Address**: 123 Memorial Drive, Suite 100, Springfield, IL 62701

## 📄 License

© 2023 Wikibituary LLC. All rights reserved.

---

**Wikibituary** - Preserving life stories for future generations through beautiful digital memorials.