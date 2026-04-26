# ClipRoll - TikTok Style WordPress Theme

A modern, mobile-first WordPress theme inspired by TikTok's sleek design and user experience. Perfect for video content creators, social media influencers, and anyone looking to create a TikTok-like platform.

## 🎯 Features

### Design & Layout
- **Dark Theme**: Modern dark design with TikTok-inspired color palette
- **Mobile-First**: Optimized for mobile devices with vertical video feed
- **Responsive Design**: Works perfectly on all devices and screen sizes
- **Video-Focused Layout**: Optimized for video content display
- **Smooth Animations**: TikTok-style hover effects and transitions
- **Custom Typography**: Modern, readable fonts with Google Fonts support

### Video Functionality
- **Vertical Video Feed**: TikTok-style full-screen video feed for mobile
- **Auto-play Videos**: Videos automatically play when in viewport
- **Video Upload**: Support for self-hosted videos and external URLs (YouTube, TikTok)
- **Video Controls**: Like, comment, share, and follow functionality
- **Video Statistics**: Track views, likes, comments, and shares
- **Video Categories**: Organize content with categories and tags
- **Video Progress**: Progress bars and loading states

### User Features
- **User Profiles**: Custom user profiles with avatars
- **Follow System**: Users can follow each other
- **Like System**: Like and unlike videos with AJAX
- **Comments**: Full comment system with threading
- **User Dashboard**: Custom pages for user content
- **Social Integration**: Built-in social sharing and follow buttons

### Customization
- **Theme Customizer**: Comprehensive customization without coding
- **Color Options**: Primary, secondary, and background color controls
- **Typography**: Font family and Google Fonts selection
- **Hero Section**: Customizable hero area with call-to-action
- **Video Settings**: Auto-play, videos per page, stats display
- **Social Media Links**: Easy social media integration
- **Footer Widgets**: Multiple footer widget areas
- **Performance Options**: Lazy loading and infinite scroll controls

### Performance & SEO
- **Fast Loading**: Optimized code and assets
- **Lazy Loading**: Load videos only when in view
- **Infinite Scroll**: Load more videos automatically
- **SEO Friendly**: Clean, semantic HTML structure
- **Mobile Optimized**: Perfect mobile experience
- **Accessibility**: WCAG compliant design
- **Security**: Built-in security enhancements
- **Database Optimization**: Automatic database cleanup

### Integration
- **WooCommerce**: Full e-commerce compatibility
- **BuddyPress**: Social networking integration
- **Custom Pages**: Upload, profile, trending, following pages
- **Search Functionality**: Advanced search with filters
- **Notification System**: User notifications and alerts

## 🚀 Installation

### Method 1: WordPress Admin
1. Download the theme ZIP file
2. Go to **Appearance > Themes** in your WordPress admin
3. Click **Add New** then **Upload Theme**
4. Choose the ClipRoll theme ZIP file and click **Install Now**
5. Activate the theme

### Method 2: FTP Upload
1. Extract the theme files
2. Upload the theme folder to `/wp-content/themes/`
3. Go to **Appearance > Themes** in WordPress admin
4. Activate the "ClipRoll" theme

## ⚙️ Configuration

### Initial Setup
1. **Import Demo Content**: Go to **Appearance > Demo Setup** to import sample videos and pages
2. **Customize Theme**: Go to **Appearance > Customize** for theme options
3. **Set Up Menus**: Create and assign navigation menus
4. **Configure Widgets**: Add widgets to sidebar and footer areas
5. **Upload Logo**: Add your custom logo in the Customizer

### Theme Customizer Options

#### Colors
- **Primary Color**: Main accent color for buttons and highlights
- **Secondary Color**: Secondary accent color
- **Background Color**: Main background color

#### Typography
- **Font Family**: Choose between System Fonts, Google Fonts, or Custom Font
- **Google Font**: Select from popular Google Fonts (Inter, Poppins, Roboto, etc.)

#### Hero Section
- **Show/Hide Hero**: Toggle hero section visibility
- **Hero Title**: Customize the main heading
- **Hero Subtitle**: Customize the subtitle text
- **CTA Button**: Customize call-to-action button text and link

#### Video Settings
- **Auto-play Videos**: Enable/disable automatic video playback
- **Videos per Page**: Set number of videos to display (5-50)
- **Show Video Stats**: Display likes, comments, and shares count

#### Social Media
- Facebook, Twitter, Instagram, YouTube, TikTok, LinkedIn, Pinterest URLs

#### Footer Settings
- **Footer Text**: Customize copyright and footer text
- **Show Footer Widgets**: Toggle footer widget areas

#### Performance
- **Lazy Load Videos**: Load videos only when in view
- **Enable Infinite Scroll**: Automatically load more videos

### Creating Video Posts
1. Go to **Videos > Add New** in your WordPress admin
2. Enter a title and description for your video
3. Add a featured image (video thumbnail)
4. Use the **Video Details** meta box to add:
   - **Video URL**: YouTube, TikTok, or other video platform URL
   - **Video File**: Upload a video file (MP4 recommended)
5. Set video statistics (likes, shares, views count)
6. Add categories and tags
7. Publish your video

### Video Requirements
- **Format**: MP4 (H.264 codec)
- **Aspect Ratio**: 9:16 (vertical) for best mobile experience
- **Resolution**: 1080x1920 or higher
- **Duration**: 15 seconds to 3 minutes
- **File Size**: Maximum 100MB

## 🎨 Customization

### CSS Customization
Add custom CSS in **Appearance > Customize > Additional CSS**:

```css
/* Example: Change primary color */
:root {
    --cliproll-primary: #your-color-here;
}

/* Example: Custom button styles */
.cta-button {
    background: linear-gradient(45deg, #your-color1, #your-color2);
}

/* Example: Custom video player styles */
.video-player {
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}
```

### Child Theme (Recommended)
For custom modifications, create a child theme:

1. Create a new folder: `cliproll-child`
2. Add `style.css` with theme header
3. Add `functions.php` to enqueue parent styles
4. Customize as needed

## 🔧 Development

### File Structure
```
cliproll/
├── style.css                 # Main stylesheet
├── index.php                 # Main template
├── header.php               # Header template
├── footer.php               # Footer template
├── functions.php            # Theme functions
├── sidebar.php              # Sidebar template
├── single.php               # Single post template
├── page.php                 # Page template
├── search.php               # Search results
├── comments.php             # Comments template
├── 404.php                  # 404 error page
├── theme.json               # Block theme support
├── inc/
│   └── demo-content.php     # Demo content importer
├── assets/
│   ├── css/
│   │   ├── custom.css       # Additional styles
│   │   └── editor-style.css # Editor styles
│   ├── js/
│   │   ├── main.js          # Main JavaScript
│   │   └── navigation.js    # Navigation JavaScript
│   └── images/              # Theme images
├── documentation.html       # Complete documentation
├── CHANGELOG.md             # Version history
└── README.md                # This file
```

### Hooks and Filters
The theme includes various hooks for customization:

```php
// Add custom content after hero section
add_action('cliproll_after_hero', 'your_custom_function');

// Modify video grid query
add_filter('cliproll_video_query', 'your_custom_query');

// Customize video player
add_filter('cliproll_video_player', 'your_custom_player');
```

## 📊 Performance Tips

1. **Optimize Images**: Use WebP format and compress images
2. **Use Caching**: Install a caching plugin like WP Rocket
3. **Minimize Plugins**: Only use necessary plugins
4. **CDN**: Use a content delivery network
5. **Database Optimization**: Regularly clean your database
6. **Video Optimization**: Compress videos and use appropriate formats

## 🔒 Security

The theme includes several security features:
- Removed WordPress version from head
- Disabled XML-RPC
- Added security headers
- Sanitized inputs and outputs
- Nonce verification for forms
- Input validation and sanitization

## 🌐 Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Internet Explorer 11+

## 📱 Mobile Support

- iOS Safari (latest)
- Android Chrome (latest)
- Responsive design for all screen sizes
- Touch-friendly interface
- Vertical video feed optimization

## 🆘 Support

### Common Issues

**Videos Not Playing?**
- Check if autoplay is enabled in theme customizer
- Ensure video URLs are valid and accessible
- Check browser autoplay policies
- Verify video file format is supported

**Theme Not Activating?**
- Check WordPress version (requires 5.0+)
- Verify PHP version (requires 7.4+)
- Check file permissions on theme directory
- Deactivate conflicting plugins

**Slow Loading?**
- Enable lazy loading in theme customizer
- Optimize video file sizes
- Use a caching plugin
- Enable CDN for faster delivery

### Getting Help
- **Documentation**: Complete HTML documentation included
- **ThemeForest Support**: Contact through ThemeForest support system
- **Demo Content**: Import demo content for testing
- **Troubleshooting**: Check documentation for common issues

## 📋 System Requirements

- **WordPress**: 5.0 or higher
- **PHP**: 7.4 or higher
- **MySQL**: 5.6 or higher
- **Memory Limit**: 64MB minimum (256MB recommended)

## 🎉 Demo Content

The theme includes a comprehensive demo content importer that creates:
- 10 sample videos with different categories
- Video categories (Comedy, Dance, Food, Travel, etc.)
- Sample pages (About, Contact, Privacy, Terms)
- Primary navigation menu
- Realistic video statistics

## 🔄 Updates

- Regular updates with new features and bug fixes
- Compatibility with latest WordPress versions
- Performance improvements and security updates
- User-requested features and enhancements

## 📄 License

This theme is licensed under GPL v2 or later. See the LICENSE file for details.

## 🙏 Credits

- **Design Inspiration**: TikTok's mobile-first video interface
- **Icons**: Feather Icons (MIT License)
- **Fonts**: Google Fonts and System Fonts
- **Development**: Modern WordPress development practices

---

**Thank you for choosing ClipRoll!** We hope this theme helps you create an amazing video-sharing platform. For detailed documentation, see the `documentation.html` file included with the theme. 