# AIMPact Website

Professional AI consulting website for AIMPact - helping growing businesses implement AI strategically.

## Project Overview

This is a PHP-based website built for Hostinger hosting, focusing on lead generation through AI Readiness Assessments and strategic consulting services.

### Target Audience
- Growing businesses (1-500 employees)
- Companies with $1M-$50M revenue
- Decision-makers exploring AI implementation

### Key Features
- **Free AI Readiness Assessment** - Primary lead capture mechanism
- **Mobile-responsive design** - Optimized for all devices
- **Fast loading** - Optimized for performance
- **Lead capture system** - Multiple conversion points
- **Professional design** - Clean, trustworthy appearance
- **SEO optimized** - Structured for search visibility

## Technical Stack

- **Frontend**: HTML5, CSS3 (Custom), Vanilla JavaScript
- **Backend**: PHP 7.4+
- **Database**: CSV files (simple storage), upgradeable to MySQL
- **Hosting**: Hostinger (PHP hosting)
- **Email**: PHP mail() function with SMTP option

## Project Structure

```
aimpact-site/
├── index.php                    # Main landing page
├── assessment.php              # AI Readiness Assessment form
├── assessment-thank-you.php    # Assessment completion page
├── contact.php                 # Contact form
├── contact-thank-you.php       # Contact completion page
├── blog/
│   ├── index.php              # Blog listing (future)
│   └── post.php               # Blog post template (future)
├── podcast.php                # Podcast page (future)
├── about.php                  # About page (future)
├── assets/
│   ├── css/
│   │   ├── styles.css         # Main stylesheet
│   │   └── components.css     # Component styles
│   ├── js/
│   │   ├── main.js            # Main functionality
│   │   └── forms.js           # Form handling
│   └── images/                # Image assets
├── includes/
│   ├── header.php             # Site header
│   ├── footer.php             # Site footer
│   ├── config.php             # Site configuration
│   └── functions.php          # Utility functions
├── forms/
│   ├── assessment-handler.php # Assessment form processor
│   └── contact-handler.php    # Contact form processor
├── data/                      # CSV data storage
└── README.md                  # This file
```

## Brand Guidelines

### Colors
- **Primary Blue**: #0EA5E9 (main brand color)
- **Secondary Blue**: #0284C7 (darker shade)
- **Text Dark**: #1F2937 (primary text)
- **Text Light**: #6B7280 (secondary text)
- **Background**: #FFFFFF (white)
- **Accent**: #F3F4F6 (light gray backgrounds)
- **Orange CTA**: #F97316 (call-to-action buttons)

### Typography
- **Font Family**: Inter (Google Fonts)
- **Headers**: Bold weights (600-700)
- **Body**: Normal weight (400)
- **CTA Buttons**: Semibold (600)

## Key Pages

### Landing Page (index.php)
Complete conversion-optimized landing page including:
- Hero section with value proposition
- Problem/solution sections
- 4-phase methodology
- Service offerings
- Client results & social proof
- FAQ section
- Multiple CTAs throughout

### AI Readiness Assessment (assessment.php)
Comprehensive lead capture form with:
- Company information collection
- AI experience evaluation
- Business priority assessment
- Form validation and security
- Thank you page with next steps

### Contact Page (contact.php)
Professional contact form with:
- Multiple contact methods
- Subject categorization
- Timeline preferences
- Confirmation system

## Form Handling

### Assessment Form
- Collects detailed business and AI readiness data
- Saves to CSV file (`data/assessments.csv`)
- Sends notification email to business
- Sends confirmation email to user
- Includes spam protection (honeypot)

### Contact Form
- General inquiry handling
- Subject-based categorization
- Timeline tracking
- Email notifications
- Thank you page with relevant next steps

### Data Storage
- CSV files for simple deployment
- Easy migration to database later
- Secure file permissions
- Spam protection included

## JavaScript Features

### Main.js
- Mobile menu toggle
- Scroll effects (header shadow, parallax)
- FAQ accordion functionality
- Download link handling
- Smooth scrolling
- Form utilities

### Forms.js
- Real-time form validation
- AJAX form submission
- Local storage auto-save (assessment)
- Error/success messaging
- Analytics tracking hooks

## CSS Architecture

### Responsive Design
- Mobile-first approach
- Breakpoints: 480px, 768px, 1024px
- Flexible grid systems
- Scalable typography

### Component System
- Reusable card components
- Consistent button styles
- Form styling system
- Modal components

## Deployment

### Hostinger Setup
1. Upload all files to public_html
2. Set file permissions (755 for folders, 644 for files)
3. Create `data` directory with write permissions
4. Update config.php with production settings
5. Test all forms and email functionality

### Environment Configuration
- Development: `ENVIRONMENT = 'development'`
- Production: `ENVIRONMENT = 'production'`
- Update email settings and analytics codes

## SEO & Analytics

### SEO Features
- Structured data markup (Schema.org)
- Open Graph meta tags
- Clean URL structure
- Fast loading times
- Mobile optimization

### Analytics Ready
- Google Analytics 4 integration
- Conversion tracking setup
- Form submission tracking
- Download tracking
- Call tracking numbers

## Performance Optimization

### Loading Speed
- Optimized CSS (no bloated frameworks)
- Minimal JavaScript
- Image optimization ready
- Font loading optimization

### Hosting Optimization
- Designed for shared hosting
- Minimal server requirements
- Efficient PHP code
- Cacheable assets

## Security Features

- Honeypot spam protection
- Input sanitization
- XSS prevention
- CSRF protection ready
- Secure file uploads (future)

## Future Enhancements

### Phase 2
- Blog system with CMS
- Podcast page integration
- Resource downloads
- User dashboard

### Phase 3
- Database migration
- Advanced analytics
- A/B testing framework
- Marketing automation integration

## Maintenance

### Regular Updates
- Content updates via PHP files
- Form data monitoring
- Performance monitoring
- Security updates

### Monitoring
- Form submission tracking
- Email delivery monitoring
- Site uptime monitoring
- Conversion rate tracking

## Support

For technical support or modifications:
- All code is well-commented
- Modular architecture for easy updates
- Clear file organization
- Responsive design principles

## License

Proprietary - AIMPact Business Use Only