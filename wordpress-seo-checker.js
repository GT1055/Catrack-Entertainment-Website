/**
 * WordPress SEO Settings Checker
 * 
 * This script will:
 * 1. Login to WordPress admin
 * 2. Check search engine visibility setting
 * 3. Verify Yoast SEO is active
 * 4. Check sitemap status
 * 5. Generate a report
 * 
 * USAGE:
 * 1. Install dependencies: npm install playwright
 * 2. Install browsers: npx playwright install
 * 3. Update credentials below
 * 4. Run: node wordpress-seo-checker.js
 */

const { chromium } = require('playwright');
const fs = require('fs');

// ========================================
// CONFIGURATION
// ========================================
const CONFIG = {
  adminUrl: 'https://catrack.com/wp-admin',
  siteUrl: 'https://catrack.com',
  username: 'YOUR_USERNAME_HERE',  // ⚠️ CHANGE THIS
  password: 'YOUR_PASSWORD_HERE',  // ⚠️ CHANGE THIS
  screenshotDir: './seo-check-screenshots',
  reportFile: './seo-check-report.txt',
  headless: true
};

// ========================================
// MAIN SCRIPT
// ========================================

async function checkWordPressSEO() {
  console.log('🔍 Starting WordPress SEO Check...\n');
  
  const report = [];
  let browser;
  
  function addToReport(line) {
    console.log(line);
    report.push(line);
  }
  
  try {
    // Launch browser
    browser = await chromium.launch({ headless: CONFIG.headless });
    const context = await browser.newContext();
    const page = await context.newPage();
    
    // Login
    addToReport('📝 Logging into WordPress...');
    await page.goto(CONFIG.adminUrl);
    
    const isLoggedIn = await page.$('div#wpbody');
    if (!isLoggedIn) {
      await page.fill('#user_login', CONFIG.username);
      await page.fill('#user_pass', CONFIG.password);
      await page.click('#wp-submit');
      await page.waitForSelector('div#wpbody', { timeout: 30000 });
    }
    addToReport('✅ Logged in successfully\n');
    
    // CHECK 1: Search Engine Visibility
    addToReport('=' .repeat(60));
    addToReport('CHECK 1: Search Engine Visibility');
    addToReport('=' .repeat(60));
    
    await page.goto(`${CONFIG.adminUrl}/options-reading.php`);
    await page.screenshot({ path: `${CONFIG.screenshotDir}/reading-settings.png` });
    
    const discourageCheckbox = await page.$('#blog_public');
    const isChecked = await discourageCheckbox.isChecked();
    
    if (isChecked) {
      addToReport('❌ CRITICAL: "Discourage search engines" is CHECKED!');
      addToReport('   This is blocking Google from indexing your site!');
      addToReport('   ACTION REQUIRED: Uncheck this box immediately!');
    } else {
      addToReport('✅ GOOD: Search engines are allowed to index your site');
    }
    addToReport('');
    
    // CHECK 2: Yoast SEO Status
    addToReport('=' .repeat(60));
    addToReport('CHECK 2: Yoast SEO Plugin Status');
    addToReport('=' .repeat(60));
    
    await page.goto(`${CONFIG.adminUrl}/plugins.php`);
    await page.screenshot({ path: `${CONFIG.screenshotDir}/plugins.png` });
    
    const yoastRow = await page.$('tr[data-slug="wordpress-seo"]');
    
    if (!yoastRow) {
      addToReport('❌ Yoast SEO is NOT installed');
      addToReport('   Location checked: /wp-content/plugins/wordpress-seo/');
    } else {
      const isActive = await yoastRow.$('.deactivate');
      if (isActive) {
        addToReport('✅ Yoast SEO is ACTIVE');
        
        const version = await yoastRow.$eval('.plugin-version-author-uri', el => el.textContent);
        addToReport(`   Version: ${version.trim()}`);
      } else {
        addToReport('⚠️  Yoast SEO is installed but NOT ACTIVE');
        addToReport('   ACTION REQUIRED: Activate the plugin');
      }
    }
    addToReport('');
    
    // CHECK 3: Sitemap
    addToReport('=' .repeat(60));
    addToReport('CHECK 3: XML Sitemap Status');
    addToReport('=' .repeat(60));
    
    // Check WordPress core sitemap
    const sitemapResponse = await page.goto(`${CONFIG.siteUrl}/wp-sitemap.xml`);
    const sitemapStatus = sitemapResponse.status();
    
    if (sitemapStatus === 200) {
      addToReport('✅ WordPress sitemap is accessible');
      addToReport(`   URL: ${CONFIG.siteUrl}/wp-sitemap.xml`);
      
      const content = await page.content();
      const urlCount = (content.match(/<sitemap>/g) || []).length;
      addToReport(`   Contains: ${urlCount} sitemap sections`);
    } else {
      addToReport(`❌ Sitemap returned status: ${sitemapStatus}`);
    }
    
    await page.screenshot({ path: `${CONFIG.screenshotDir}/sitemap.png` });
    addToReport('');
    
    // CHECK 4: Robots.txt
    addToReport('=' .repeat(60));
    addToReport('CHECK 4: Robots.txt');
    addToReport('=' .repeat(60));
    
    const robotsResponse = await page.goto(`${CONFIG.siteUrl}/robots.txt`);
    const robotsStatus = robotsResponse.status();
    
    if (robotsStatus === 200) {
      addToReport('✅ Robots.txt is accessible');
      addToReport(`   URL: ${CONFIG.siteUrl}/robots.txt`);
      
      const robotsContent = await page.textContent('body');
      if (robotsContent.includes('Disallow: /')) {
        addToReport('⚠️  WARNING: robots.txt contains "Disallow: /"');
        addToReport('   This may block search engines!');
      }
      if (robotsContent.includes('Sitemap:')) {
        addToReport('✅ Robots.txt points to sitemap');
      }
      
      addToReport('\n   Content:');
      robotsContent.split('\n').slice(0, 10).forEach(line => {
        addToReport(`   ${line}`);
      });
    } else {
      addToReport(`⚠️  Robots.txt status: ${robotsStatus}`);
    }
    addToReport('');
    
    // CHECK 5: Homepage Meta Tags
    addToReport('=' .repeat(60));
    addToReport('CHECK 5: Homepage Meta Tags');
    addToReport('=' .repeat(60));
    
    await page.goto(CONFIG.siteUrl);
    
    // Check for meta description
    const metaDesc = await page.$('meta[name="description"]');
    if (metaDesc) {
      const content = await metaDesc.getAttribute('content');
      addToReport('✅ Meta description found:');
      addToReport(`   "${content}"`);
      addToReport(`   Length: ${content.length} characters (ideal: 150-160)`);
    } else {
      addToReport('❌ No meta description found');
    }
    
    // Check for noindex
    const metaRobots = await page.$('meta[name="robots"]');
    if (metaRobots) {
      const content = await metaRobots.getAttribute('content');
      if (content.includes('noindex')) {
        addToReport('❌ CRITICAL: Homepage has "noindex" meta tag!');
      } else {
        addToReport(`✅ Meta robots: ${content}`);
      }
    }
    
    // Check title
    const title = await page.title();
    addToReport(`\n✅ Page title: "${title}"`);
    addToReport(`   Length: ${title.length} characters (ideal: 50-60)`);
    
    await page.screenshot({ path: `${CONFIG.screenshotDir}/homepage.png` });
    addToReport('');
    
    // SUMMARY
    addToReport('=' .repeat(60));
    addToReport('SUMMARY & RECOMMENDATIONS');
    addToReport('=' .repeat(60));
    
    if (isChecked) {
      addToReport('🚨 CRITICAL ACTION: Uncheck "Discourage search engines" in Settings > Reading');
    }
    
    if (!yoastRow || !(await yoastRow.$('.deactivate'))) {
      addToReport('⚡ HIGH PRIORITY: Activate Yoast SEO plugin');
    }
    
    addToReport('\n📋 Next Steps:');
    addToReport('1. Fix any critical issues above');
    addToReport('2. Set up Google Search Console');
    addToReport('3. Submit sitemap to Google');
    addToReport('4. Optimize meta descriptions');
    addToReport('5. Start creating quality content');
    
    addToReport('\n✅ SEO check complete!');
    addToReport(`📸 Screenshots saved to: ${CONFIG.screenshotDir}`);
    addToReport(`📄 Report saved to: ${CONFIG.reportFile}`);
    
  } catch (error) {
    addToReport(`\n❌ ERROR: ${error.message}`);
    console.error(error);
  } finally {
    if (browser) {
      await browser.close();
    }
    
    // Save report
    fs.writeFileSync(CONFIG.reportFile, report.join('\n'));
  }
}

// ========================================
// RUN SCRIPT
// ========================================

(async () => {
  // Create screenshot directory
  if (!fs.existsSync(CONFIG.screenshotDir)) {
    fs.mkdirSync(CONFIG.screenshotDir, { recursive: true });
  }
  
  // Check credentials
  if (CONFIG.username === 'YOUR_USERNAME_HERE') {
    console.error('❌ Please update your WordPress credentials in the script!');
    process.exit(1);
  }
  
  await checkWordPressSEO();
})();
