# TDFX - Advanced Investment System

A comprehensive, secure, and high-performance HYIP (High-Yield Investment Program) web application built with Laravel 12.

## 🚀 Features

### Admin Features
- **Dashboard**: Complete overview with immediate tasks, statistics, and recent data
- **Customer Management**: Manage users, edit details, adjust balances, send messages
- **KYC Management**: Review and approve user KYC submissions
- **Investment Schema Management**: Create and manage investment plans with hourly/daily returns
- **Transaction Management**: Monitor all deposits, withdrawals, and investments
- **Payment Gateway Management**: Configure multiple payment methods
- **User Rankings & Badges**: Set up ranking levels with bonus systems
- **Referral System**: Multi-level referral with target-based bonuses
- **Support Ticket System**: Handle user support requests
- **Staff Management**: Role-based access control for admin staff
- **Theme Management**: Multiple themes with custom HTML upload support
- **Site Settings**: Comprehensive configuration options
- **Language Support**: Multi-language support
- **Email Templates**: Customizable email notifications
- **Analytics & Reports**: Detailed statistics and reporting

### User Features
- **Dashboard**: Wallet overview, KYC status, ranking badges, referral links
- **Investment Plans**: Browse and invest in various schemes
- **Wallet System**: Main, Profit, and Referral wallets with exchange capabilities
- **Deposit & Withdrawal**: Multiple payment methods with manual/automatic processing
- **KYC Submission**: Complete KYC verification process
- **Support System**: Create and manage support tickets
- **Referral Program**: Earn bonuses through referrals
- **Ranking System**: Unlock badges and earn ranking bonuses
- **Profile Management**: Update personal information and settings

### Technical Features
- **Responsive Design**: Mobile-first, modern UI with Tailwind CSS
- **Security**: 2FA support, secure authentication, admin middleware
- **Performance**: Optimized database queries, caching support
- **Scalability**: Modular architecture, easy to extend
- **Multi-currency**: Support for various currencies and payment methods
- **Real-time Updates**: Live dashboard updates and notifications

## 🛠️ System Requirements

- **PHP**: >= 8.1
- **Laravel**: >= 9.3 (Currently using Laravel 12)
- **Database**: MySQL 5.7+ or SQLite
- **Web Server**: Apache/Nginx
- **Extensions**: PHP extensions for database, JSON, etc.

## 📦 Installation

### 1. Clone the Repository
```bash
git clone <repository-url>
cd tdfx
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` file with your database credentials and other settings.

### 4. Database Setup
```bash
php artisan migrate
php artisan db:seed --class=AdminUserSeeder
php artisan db:seed --class=SampleDataSeeder
```

### 5. Storage Setup
```bash
php artisan storage:link
```

### 6. Build Assets (Optional)
```bash
npm run build
```

### 7. Start the Application
```bash
php artisan serve
```

## 🔐 Default Credentials

After running the seeders, you'll have access to:

### Admin Account
- **Email**: admin@tdfx.com
- **Password**: admin123

### Sample User Account
- **Email**: john@example.com
- **Password**: password123

## 🗄️ Database Structure

The application includes the following main tables:

- **users**: User accounts with wallet balances and KYC status
- **schemas**: Investment plans and configurations
- **investments**: User investment records
- **transactions**: All financial transactions
- **deposits**: Deposit requests and history
- **withdrawals**: Withdrawal requests and processing
- **kyc_requests**: KYC verification submissions
- **support_tickets**: User support requests
- **payment_gateways**: Payment method configurations
- **user_rankings**: Ranking levels and badges
- **referrals**: Referral relationships and bonuses
- **notifications**: System and user notifications
- **site_settings**: Application configuration
- **themes**: Theme management
- **languages**: Multi-language support

## 🎨 Customization

### Themes
- Located in `resources/views/themes/`
- Easy to create custom themes
- Support for HTML theme uploads

### Colors
- Primary color scheme: Green (#22c55e)
- Customizable through Tailwind CSS configuration
- Located in view files and CSS

### Languages
- Multi-language support
- Easy to add new languages
- Translation files in `resources/lang/`

## 🔧 Configuration

### Site Settings
Access admin panel → Settings to configure:
- Site name, title, and contact information
- Currency and timezone settings
- KYC requirements
- Withdrawal limits
- Referral bonuses
- Maintenance mode

### Payment Gateways
Configure payment methods in admin panel:
- PayPal, Stripe, Bitcoin, etc.
- Fee structures
- Currency support
- Status management

### Investment Schemas
Create and manage investment plans:
- Return rates and intervals
- Investment limits
- Duration settings
- Featured status

## 📱 Mobile Responsiveness

The application is fully responsive and optimized for:
- Desktop computers
- Tablets
- Mobile phones
- All modern browsers

## 🚀 Deployment

### Production Considerations
1. Set `APP_ENV=production` in `.env`
2. Configure proper database credentials
3. Set up SSL certificates
4. Configure web server (Apache/Nginx)
5. Set up proper file permissions
6. Configure caching (Redis/Memcached)
7. Set up backup systems

### Security Checklist
- [ ] Change default admin credentials
- [ ] Configure proper file permissions
- [ ] Set up SSL/TLS
- [ ] Configure firewall rules
- [ ] Regular security updates
- [ ] Database backup strategy
- [ ] Monitor access logs

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is proprietary software. All rights reserved.

## 🆘 Support

For support and questions:
- Email: support@tdfx.com
- Documentation: Check the admin panel help section
- Issues: Use the support ticket system

## 🔄 Updates

Regular updates include:
- Security patches
- New features
- Performance improvements
- Bug fixes
- UI/UX enhancements

---

**TDFX - Advanced Investment System** - Built with ❤️ using Laravel
