# WordPress Automation Scripts for catrack.com

## 📦 What's Included

I've created two powerful automation scripts for you:

1. **`wordpress-yoast-activator.js`** - Activates Yoast SEO plugin
2. **`wordpress-seo-checker.js`** - Comprehensive SEO settings audit

## 🚀 Quick Start

### Step 1: Install Prerequisites

```bash
# Install Node.js (if not already installed)
# Download from: https://nodejs.org/ (v18 or higher)

# Install Playwright
npm install playwright

# Install browser binaries
npx playwright install
```

### Step 2: Configure Scripts

Open each script file and update these lines:

```javascript
username: 'YOUR_USERNAME_HERE',  // ⚠️ Replace with your WP admin username
password: 'YOUR_PASSWORD_HERE',  // ⚠️ Replace with your WP admin password
```

**⚠️ SECURITY NOTE:** 
- Never commit these files to Git with real credentials
- Consider using environment variables for production
- Delete credentials after use

### Step 3: Run Scripts

```bash
# Activate Yoast SEO
node wordpress-yoast-activator.js

# Check SEO settings
node wordpress-seo-checker.js
```

---

## 📋 Script 1: Yoast SEO Activator

### What it does:
- ✅ Logs into WordPress admin
- ✅ Navigates to Plugins page
- ✅ Finds Yoast SEO plugin
- ✅ Activates it
- ✅ Verifies activation
- ✅ Takes screenshots of each step
- ✅ Opens Yoast dashboard

### Usage:

```bash
node wordpress-yoast-activator.js
```

### Output:
- Screenshots in `./screenshots/` directory
- Console output showing progress
- Success/error messages

### Options:

To see the browser in action (not headless):

```javascript
// In the script, change:
headless: false  // Was: true
```

---

## 📋 Script 2: SEO Settings Checker

### What it does:
- ✅ Checks "Discourage search engines" setting
- ✅ Verifies Yoast SEO plugin status
- ✅ Tests XML sitemap accessibility
- ✅ Checks robots.txt
- ✅ Analyzes homepage meta tags
- ✅ Generates detailed report

### Usage:

```bash
node wordpress-seo-checker.js
```

### Output:
- `seo-check-report.txt` - Full text report
- Screenshots in `./seo-check-screenshots/`
- Console output with findings

### Sample Report:

```
============================================================
CHECK 1: Search Engine Visibility
============================================================
✅ GOOD: Search engines are allowed to index your site

============================================================
CHECK 2: Yoast SEO Plugin Status
============================================================
✅ Yoast SEO is ACTIVE
   Version: 26.1.1

============================================================
CHECK 3: XML Sitemap Status
============================================================
✅ WordPress sitemap is accessible
   URL: https://catrack.com/wp-sitemap.xml
   Contains: 3 sitemap sections
```

---

## 🔧 Troubleshooting

### Error: "Cannot find module 'playwright'"

```bash
npm install playwright
npx playwright install
```

### Error: "Navigation timeout"

- Check your internet connection
- Increase timeout in script:
  ```javascript
  timeout: 60000  // 60 seconds
  ```

### Error: "Invalid credentials"

- Double-check username and password
- Make sure you're using admin account
- Try logging in manually first

### Screenshots are blank

- Set `headless: false` to see what's happening
- Check if selectors have changed
- Website might be slow - increase wait times

### Browser doesn't close

- Press Ctrl+C to terminate
- Check Task Manager and kill node processes

---

## 🎯 Advanced Usage

### Run with Environment Variables

Create a `.env` file:

```env
WP_ADMIN_URL=https://catrack.com/wp-admin
WP_USERNAME=your_username
WP_PASSWORD=your_password
```

Update script to use:

```javascript
require('dotenv').config();

const CONFIG = {
  adminUrl: process.env.WP_ADMIN_URL,
  username: process.env.WP_USERNAME,
  password: process.env.WP_PASSWORD,
  // ...
};
```

### Schedule with Cron (Linux/Mac)

```bash
# Run SEO check daily at 9 AM
0 9 * * * cd /path/to/scripts && node wordpress-seo-checker.js
```

### Create Package.json

```json
{
  "name": "catrack-wp-automation",
  "version": "1.0.0",
  "scripts": {
    "activate-yoast": "node wordpress-yoast-activator.js",
    "check-seo": "node wordpress-seo-checker.js",
    "both": "npm run activate-yoast && npm run check-seo"
  },
  "dependencies": {
    "playwright": "^1.40.0"
  }
}
```

Then run with:

```bash
npm run activate-yoast
npm run check-seo
npm run both
```

---

## 🛡️ Security Best Practices

1. **Never commit credentials to Git**
   ```bash
   # Add to .gitignore:
   .env
   *credentials*
   config.local.js
   ```

2. **Use environment variables**
   - Install: `npm install dotenv`
   - Store credentials in `.env` file
   - Add `.env` to `.gitignore`

3. **Limit script access**
   ```bash
   chmod 700 wordpress-*.js  # Only you can execute
   ```

4. **Delete credentials after use**
   - Clear credentials from scripts
   - Or delete the scripts entirely after use

5. **Use application passwords (WordPress 5.6+)**
   - Go to Users → Your Profile
   - Scroll to "Application Passwords"
   - Generate a password for scripts
   - More secure than main password

---

## 📚 Creating More Scripts

### Template for New Automation:

```javascript
const { chromium } = require('playwright');

async function yourAutomation() {
  const browser = await chromium.launch({ headless: true });
  const page = await browser.newPage();
  
  try {
    // 1. Login
    await page.goto('https://catrack.com/wp-admin');
    await page.fill('#user_login', 'username');
    await page.fill('#user_pass', 'password');
    await page.click('#wp-submit');
    await page.waitForSelector('div#wpbody');
    
    // 2. Your automation here
    // ...
    
    // 3. Take screenshot
    await page.screenshot({ path: 'result.png' });
    
  } catch (error) {
    console.error('Error:', error);
  } finally {
    await browser.close();
  }
}

yourAutomation();
```

### Useful Playwright Commands:

```javascript
// Navigation
await page.goto(url);
await page.goBack();
await page.reload();

// Clicking
await page.click('selector');
await page.dblclick('selector');

// Typing
await page.fill('selector', 'text');
await page.type('selector', 'text', { delay: 100 });

// Waiting
await page.waitForSelector('selector');
await page.waitForTimeout(2000);
await page.waitForLoadState('networkidle');

// Getting info
const text = await page.textContent('selector');
const value = await page.inputValue('selector');
const isVisible = await page.isVisible('selector');
const isChecked = await page.isChecked('selector');

// Screenshots
await page.screenshot({ path: 'screenshot.png' });
await page.screenshot({ path: 'full.png', fullPage: true });
```

---

## 🎓 Next Steps

After running these scripts:

1. **Manual verification**
   - Check WordPress admin manually
   - Verify Yoast SEO is working
   - Review SEO report findings

2. **Fix critical issues**
   - Uncheck "Discourage search engines" if needed
   - Configure Yoast SEO settings
   - Optimize meta descriptions

3. **Set up Google Search Console**
   - Follow the manual guide
   - Submit sitemap
   - Request indexing

4. **Create more automation**
   - Homepage optimization script
   - Bulk page optimizer
   - Content publisher

---

## 📞 Support

- **Playwright Docs:** https://playwright.dev/
- **WordPress Codex:** https://codex.wordpress.org/
- **Yoast SEO:** https://yoast.com/help/

---

## ✅ Success Checklist

After running scripts, you should have:

- [x] Yoast SEO activated
- [x] SEO report generated
- [x] Critical issues identified
- [x] Screenshots of current state
- [x] Clear action items

---

**Created:** October 9, 2025  
**For:** catrack.com SEO optimization  
**License:** Use freely for this project

---

🎯 **Ready to use!** Just update credentials and run the scripts.
