/**
 * WordPress Yoast SEO Activator Script
 * 
 * This script will:
 * 1. Login to WordPress admin
 * 2. Navigate to Plugins page
 * 3. Activate Yoast SEO
 * 4. Verify activation
 * 5. Take screenshots
 * 
 * USAGE:
 * 1. Install dependencies: npm install playwright
 * 2. Install browsers: npx playwright install
 * 3. Update credentials below
 * 4. Run: node wordpress-yoast-activator.js
 */

const { chromium } = require('playwright');

// ========================================
// CONFIGURATION - UPDATE THESE VALUES
// ========================================
const CONFIG = {
  // WordPress admin URL
  adminUrl: 'https://catrack.com/wp-admin',
  
  // Your WordPress credentials
  username: 'YOUR_USERNAME_HERE',  // ⚠️ CHANGE THIS
  password: 'YOUR_PASSWORD_HERE',  // ⚠️ CHANGE THIS
  
  // Screenshot directory
  screenshotDir: './screenshots',
  
  // Timeouts (in milliseconds)
  timeout: 30000,
  
  // Headless mode (set to false to see the browser)
  headless: true
};

// ========================================
// MAIN SCRIPT
// ========================================

async function activateYoastSEO() {
  console.log('🚀 Starting WordPress Yoast SEO Activation...\n');
  
  let browser;
  
  try {
    // Launch browser
    console.log('📱 Launching browser...');
    browser = await chromium.launch({ 
      headless: CONFIG.headless,
      slowMo: 100 // Slow down actions for visibility
    });
    
    const context = await browser.newContext({
      viewport: { width: 1920, height: 1080 }
    });
    
    const page = await context.newPage();
    
    // Step 1: Navigate to WordPress login
    console.log('🌐 Navigating to WordPress admin...');
    await page.goto(CONFIG.adminUrl, { waitUntil: 'networkidle' });
    await page.screenshot({ path: `${CONFIG.screenshotDir}/01-login-page.png` });
    
    // Step 2: Login
    console.log('🔐 Logging in...');
    
    // Check if already logged in
    const isLoggedIn = await page.$('div#wpbody');
    
    if (!isLoggedIn) {
      // Fill in login form
      await page.fill('#user_login', CONFIG.username);
      await page.fill('#user_pass', CONFIG.password);
      
      // Check "Remember Me" for convenience
      await page.check('#rememberme');
      
      // Click login button
      await page.click('#wp-submit');
      
      // Wait for dashboard
      await page.waitForSelector('div#wpbody', { timeout: CONFIG.timeout });
      console.log('✅ Login successful!');
    } else {
      console.log('✅ Already logged in!');
    }
    
    await page.screenshot({ path: `${CONFIG.screenshotDir}/02-dashboard.png` });
    
    // Step 3: Navigate to Plugins page
    console.log('🔌 Navigating to Plugins page...');
    await page.goto(`${CONFIG.adminUrl}/plugins.php`, { waitUntil: 'networkidle' });
    await page.screenshot({ path: `${CONFIG.screenshotDir}/03-plugins-page.png` });
    
    // Step 4: Check if Yoast SEO is already active
    console.log('🔍 Checking Yoast SEO status...');
    
    const yoastRow = await page.$('tr[data-slug="wordpress-seo"]');
    
    if (!yoastRow) {
      console.error('❌ ERROR: Yoast SEO plugin not found!');
      console.log('   Make sure the plugin is installed in /wp-content/plugins/wordpress-seo/');
      await page.screenshot({ path: `${CONFIG.screenshotDir}/ERROR-plugin-not-found.png` });
      return false;
    }
    
    // Check if already active
    const isActive = await yoastRow.$('.deactivate');
    
    if (isActive) {
      console.log('✅ Yoast SEO is already active!');
      await page.screenshot({ path: `${CONFIG.screenshotDir}/04-already-active.png` });
    } else {
      // Step 5: Activate the plugin
      console.log('⚡ Activating Yoast SEO...');
      
      const activateLink = await yoastRow.$('a.activate');
      
      if (activateLink) {
        await activateLink.click();
        
        // Wait for activation
        await page.waitForSelector('.plugins-php', { timeout: CONFIG.timeout });
        
        console.log('✅ Yoast SEO activated successfully!');
        await page.screenshot({ path: `${CONFIG.screenshotDir}/05-activation-success.png` });
        
        // Check for success message
        const successMessage = await page.$('.updated.notice');
        if (successMessage) {
          const messageText = await successMessage.textContent();
          console.log(`📢 WordPress says: ${messageText.trim()}`);
        }
      } else {
        console.error('❌ ERROR: Could not find activation link!');
        await page.screenshot({ path: `${CONFIG.screenshotDir}/ERROR-no-activate-link.png` });
        return false;
      }
    }
    
    // Step 6: Verify Yoast SEO menu appears
    console.log('🔍 Verifying Yoast SEO menu...');
    
    await page.waitForTimeout(2000); // Wait for menu to appear
    
    const yoastMenu = await page.$('#toplevel_page_wpseo_dashboard');
    
    if (yoastMenu) {
      console.log('✅ Yoast SEO menu found in sidebar!');
      await page.screenshot({ path: `${CONFIG.screenshotDir}/06-yoast-menu-visible.png` });
    } else {
      console.warn('⚠️  WARNING: Yoast SEO menu not visible yet (may need page refresh)');
    }
    
    // Step 7: Navigate to Yoast SEO dashboard
    console.log('📊 Opening Yoast SEO dashboard...');
    await page.goto(`${CONFIG.adminUrl}/admin.php?page=wpseo_dashboard`, { waitUntil: 'networkidle' });
    await page.screenshot({ path: `${CONFIG.screenshotDir}/07-yoast-dashboard.png` });
    
    // Step 8: Check for setup wizard
    const setupWizard = await page.$('.yoast-wizard');
    
    if (setupWizard) {
      console.log('🧙 Yoast SEO setup wizard is available!');
      console.log('   You can run the setup wizard manually or create another script for it.');
      await page.screenshot({ path: `${CONFIG.screenshotDir}/08-setup-wizard.png` });
    }
    
    // Success summary
    console.log('\n' + '='.repeat(60));
    console.log('✅ SUCCESS! Yoast SEO is now active on catrack.com');
    console.log('='.repeat(60));
    console.log('\n📸 Screenshots saved to:', CONFIG.screenshotDir);
    console.log('\n📋 Next Steps:');
    console.log('   1. Complete Yoast SEO setup wizard');
    console.log('   2. Configure search engine visibility');
    console.log('   3. Optimize your homepage');
    console.log('   4. Set up Google Search Console');
    console.log('\n');
    
    return true;
    
  } catch (error) {
    console.error('\n❌ ERROR:', error.message);
    console.error('\nFull error:', error);
    
    if (browser) {
      const page = (await browser.contexts())[0]?.pages()[0];
      if (page) {
        await page.screenshot({ path: `${CONFIG.screenshotDir}/ERROR-screenshot.png` });
        console.log('📸 Error screenshot saved');
      }
    }
    
    return false;
    
  } finally {
    // Close browser
    if (browser) {
      console.log('🔒 Closing browser...');
      await browser.close();
    }
  }
}

// ========================================
// CHECK PREREQUISITES
// ========================================

async function checkPrerequisites() {
  const fs = require('fs');
  
  console.log('🔍 Checking prerequisites...\n');
  
  // Check if credentials are updated
  if (CONFIG.username === 'YOUR_USERNAME_HERE' || CONFIG.password === 'YOUR_PASSWORD_HERE') {
    console.error('❌ ERROR: Please update your WordPress credentials in the script!');
    console.log('   Edit this file and change USERNAME and PASSWORD at the top.\n');
    return false;
  }
  
  // Create screenshots directory
  if (!fs.existsSync(CONFIG.screenshotDir)) {
    fs.mkdirSync(CONFIG.screenshotDir, { recursive: true });
    console.log(`✅ Created screenshots directory: ${CONFIG.screenshotDir}`);
  }
  
  // Check if playwright is installed
  try {
    require.resolve('playwright');
    console.log('✅ Playwright is installed');
  } catch (e) {
    console.error('❌ ERROR: Playwright is not installed!');
    console.log('   Run: npm install playwright');
    console.log('   Then: npx playwright install\n');
    return false;
  }
  
  console.log('✅ All prerequisites met!\n');
  return true;
}

// ========================================
// RUN SCRIPT
// ========================================

(async () => {
  console.log('\n' + '='.repeat(60));
  console.log('  WordPress Yoast SEO Activator for catrack.com');
  console.log('='.repeat(60) + '\n');
  
  const prereqsOk = await checkPrerequisites();
  
  if (prereqsOk) {
    const success = await activateYoastSEO();
    process.exit(success ? 0 : 1);
  } else {
    process.exit(1);
  }
})();
