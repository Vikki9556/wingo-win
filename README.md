# Live Data Selling - PHP MySQL Application

A complete web application for managing live data selling sessions with real-time progress tracking and earnings calculation.

## Features

- 📊 **Real-time Session Management** - Start, pause, stop, and reset data selling sessions
- 💰 **Earnings Tracking** - Live calculation of earnings based on data sold
- 📈 **Progress Monitoring** - Visual progress bar with percentage and ETA
- ⚙️ **Customizable Settings** - Configure rate, speed, target, and update intervals
- ⌨️ **Keyboard Shortcuts** - Space for start/pause, S for stop
- 🎨 **Modern UI** - Beautiful dark theme with gradient effects
- 📱 **Responsive Design** - Works on all devices

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **AJAX**: Real-time updates without page refresh

## Installation

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Web browser (Chrome, Firefox, Safari, Edge)

### Setup Instructions

1. **Clone or Download the Project**
   ```bash
   cd /var/www/html/
   # Copy all files to your web server directory
   ```

2. **Create Database**
   ```bash
   mysql -u root -p
   ```
   
   Then run:
   ```sql
   source database.sql
   ```
   
   Or import via phpMyAdmin:
   - Open phpMyAdmin
   - Create new database: `live_data_selling`
   - Import `database.sql` file

3. **Configure Database Connection**
   
   Edit `config.php` and update database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'live_data_selling');
   ```

4. **Set Permissions**
   ```bash
   chmod 755 /var/www/html/live-data-selling
   chmod 644 /var/www/html/live-data-selling/*.php
   ```

5. **Access Application**
   
   Open your browser and navigate to:
   ```
   http://localhost/live-data-selling/
   ```

## Default Login

- **Username**: demo
- **Email**: demo@example.com
- **Password**: password

## Usage

### Starting a Session

1. Configure your settings:
   - **Rate (₹/MB)**: Set the price per megabyte
   - **Speed (MB/s)**: Set the data transfer speed
   - **Target (MB)**: Set the target amount of data to sell
   - **Update Interval (ms)**: Set how often the progress updates

2. Click **"Start Selling"** button or press **Space**

3. Monitor real-time progress:
   - Data sold in MB
   - Earnings in ₹
   - Progress percentage
   - Elapsed time and ETA

### Controlling the Session

- **Pause**: Click "Pause" button or press **Space** while running
- **Resume**: Click "Start Selling" button or press **Space** while paused
- **Stop & Withdraw**: Click "Stop & Withdraw" button or press **S** key
- **Reset**: Click "Reset" button to clear all progress

### Keyboard Shortcuts

- **Space**: Start/Pause session
- **S**: Stop and withdraw earnings

## File Structure

```
live-data-selling/
├── index.php           # Main application page
├── config.php          # Database configuration
├── functions.php       # Core PHP functions
├── api.php            # REST API endpoints
├── app.js             # Frontend JavaScript
├── database.sql       # Database schema
└── README.md          # Documentation
```

## API Endpoints

All endpoints are in `api.php`:

- `GET /api.php?action=get_session` - Get active session
- `POST /api.php?action=create_session` - Create new session
- `POST /api.php?action=start_session` - Start session
- `POST /api.php?action=pause_session` - Pause session
- `POST /api.php?action=stop_session` - Stop and withdraw
- `POST /api.php?action=reset_session` - Reset session
- `POST /api.php?action=update_progress` - Update progress
- `POST /api.php?action=update_settings` - Update settings
- `GET /api.php?action=get_balance` - Get user balance

## Database Schema

### Tables

1. **users** - User accounts and balances
2. **sessions** - Data selling sessions
3. **transactions** - Transaction history

## Troubleshooting

### Database Connection Error

- Check database credentials in `config.php`
- Ensure MySQL service is running
- Verify database exists and user has permissions

### Session Not Starting

- Check browser console for JavaScript errors
- Verify API endpoints are accessible
- Check PHP error logs

### Progress Not Updating

- Ensure update interval is set correctly
- Check network tab for failed AJAX requests
- Verify session status in database

## Security Notes

⚠️ **Important**: This is a demo application. For production use:

1. Implement proper user authentication
2. Add CSRF protection
3. Sanitize all user inputs
4. Use prepared statements (already implemented)
5. Enable HTTPS
6. Add rate limiting
7. Implement proper session management
8. Add input validation on server side

## Browser Compatibility

- ✅ Chrome 90+
- ✅ Firefox 88+
- ✅ Safari 14+
- ✅ Edge 90+

## License

This project is open source and available for educational purposes.

## Support

For issues or questions, please check:
- Database connection settings
- PHP error logs
- Browser console errors
- MySQL error logs

## Credits

Developed with ❤️ using PHP, MySQL, and modern web technologies.
