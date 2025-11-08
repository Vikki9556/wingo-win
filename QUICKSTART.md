# 🚀 Quick Start Guide

## Installation (5 Minutes)

### Method 1: Using Installation Wizard (Recommended)

1. **Copy files to web server**
   ```bash
   # Copy all files to your web root
   cp -r * /var/www/html/live-data-selling/
   ```

2. **Open installation wizard**
   ```
   http://localhost/live-data-selling/install.php
   ```

3. **Enter database credentials**
   - Host: `localhost`
   - Username: `root`
   - Password: (your MySQL password)
   - Database: `live_data_selling`

4. **Click "Install Now"**

5. **Done!** Access the app at:
   ```
   http://localhost/live-data-selling/
   ```

### Method 2: Manual Installation

1. **Create database**
   ```bash
   mysql -u root -p
   ```
   ```sql
   CREATE DATABASE live_data_selling;
   USE live_data_selling;
   SOURCE database.sql;
   EXIT;
   ```

2. **Update config.php**
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'live_data_selling');
   ```

3. **Access application**
   ```
   http://localhost/live-data-selling/
   ```

## Default Login

```
Username: demo
Email: demo@example.com
Password: password
```

## Quick Usage

### 1. Configure Settings
- **Rate**: ₹1.70 per MB (default)
- **Speed**: 5.0 MB/s (default)
- **Target**: 500 MB (default)

### 2. Start Selling
- Click **"Start Selling"** button
- Or press **Space** key

### 3. Monitor Progress
- Watch real-time data sold
- Track earnings
- View progress percentage
- Check ETA

### 4. Control Session
- **Pause**: Click "Pause" or press **Space**
- **Resume**: Click "Start Selling" or press **Space**
- **Stop**: Click "Stop & Withdraw" or press **S**
- **Reset**: Click "Reset" button

## Keyboard Shortcuts

| Key | Action |
|-----|--------|
| `Space` | Start/Pause session |
| `S` | Stop and withdraw |

## Troubleshooting

### Can't connect to database?
- Check MySQL is running: `sudo systemctl status mysql`
- Verify credentials in `config.php`
- Check database exists: `SHOW DATABASES;`

### Page not loading?
- Check Apache/Nginx is running
- Verify PHP is installed: `php -v`
- Check file permissions: `chmod 755 /var/www/html/live-data-selling`

### Session not starting?
- Open browser console (F12)
- Check for JavaScript errors
- Verify API endpoints are accessible

## File Structure

```
live-data-selling/
├── index.php          # Main application
├── install.php        # Installation wizard
├── config.php         # Database config
├── functions.php      # Core functions
├── api.php           # API endpoints
├── app.js            # Frontend logic
├── database.sql      # Database schema
├── README.md         # Full documentation
└── QUICKSTART.md     # This file
```

## Next Steps

1. ✅ Install application
2. ✅ Login with demo account
3. ✅ Start your first session
4. 📖 Read full [README.md](README.md) for advanced features
5. 🔒 Implement authentication for production use

## Support

Need help? Check:
- Full documentation: [README.md](README.md)
- PHP error logs: `/var/log/apache2/error.log`
- Browser console: Press F12
- MySQL logs: `/var/log/mysql/error.log`

## Production Checklist

Before deploying to production:

- [ ] Change database password
- [ ] Implement user authentication
- [ ] Enable HTTPS
- [ ] Add CSRF protection
- [ ] Set up backups
- [ ] Configure firewall
- [ ] Add rate limiting
- [ ] Review security settings

---

**Enjoy using Live Data Selling! 🎉**
