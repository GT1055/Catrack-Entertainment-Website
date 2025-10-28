# How to Activate playwright.mcp in Cursor

## What is playwright.mcp?

`playwright.mcp` is an MCP (Model Context Protocol) server that allows AI agents to control web browsers using Playwright. This would enable automated WordPress admin actions like:
- Logging into WordPress
- Activating plugins
- Changing settings
- Creating posts
- And more!

---

## 🚀 Setup Instructions

### Method 1: Configure in Cursor Settings (Recommended)

1. **Open Cursor Settings**
   - Click on the gear icon ⚙️ in the bottom left
   - Or press `Cmd/Ctrl + ,`

2. **Navigate to MCP Settings**
   - Look for "Model Context Protocol" or "MCP" section
   - Or search for "MCP" in settings search bar

3. **Add playwright.mcp Server**
   
   You'll need to add a configuration like this:

   ```json
   {
     "mcpServers": {
       "playwright": {
         "command": "npx",
         "args": [
           "-y",
           "@modelcontextprotocol/server-playwright"
         ]
       }
     }
   }
   ```

4. **Restart Cursor**
   - Close and reopen Cursor
   - Or reload the window

5. **Verify Installation**
   - Open a new chat/agent session
   - The playwright tools should now be available

---

### Method 2: Install Playwright MCP Locally

If the above doesn't work, you may need to install it first:

1. **Install Node.js** (if not already installed)
   - Download from: https://nodejs.org/
   - Version 18+ recommended

2. **Install Playwright MCP Server**
   ```bash
   npm install -g @modelcontextprotocol/server-playwright
   ```

3. **Configure in Cursor**
   Add to your Cursor MCP config:
   ```json
   {
     "mcpServers": {
       "playwright": {
         "command": "playwright-mcp",
         "args": []
       }
     }
   }
   ```

4. **Restart Cursor**

---

### Method 3: Alternative - Use Node Script

If MCP setup is complex, you can create a custom Node.js script:

1. **Install Playwright**
   ```bash
   npm install -g playwright
   npx playwright install
   ```

2. **I'll create an automation script for you** (see below)

---

## 📝 Alternative: Custom Automation Scripts

Since `playwright.mcp` might take time to set up, I can create Node.js scripts you can run directly:

### Would you like me to create:

1. **WordPress Auto-Login Script**
   - Logs into WP admin
   - Takes screenshots
   - Returns status

2. **Plugin Activation Script**
   - Logs in
   - Activates Yoast SEO
   - Verifies activation

3. **Settings Check Script**
   - Verifies search engine visibility setting
   - Checks for critical SEO issues

4. **Full SEO Setup Script**
   - Does all critical actions
   - Generates report

Let me know which you'd like, and I'll create it!

---

## 🔍 Where to Find MCP Configuration File

The MCP configuration is usually in one of these locations:

**macOS:**
```
~/Library/Application Support/Cursor/User/globalStorage/settings.json
```

**Linux:**
```
~/.config/Cursor/User/globalStorage/settings.json
```

**Windows:**
```
%APPDATA%\Cursor\User\globalStorage\settings.json
```

---

## 🆘 Troubleshooting

### Issue: Can't find MCP settings in Cursor
**Solution:**
- Update Cursor to latest version
- MCP support may not be available in older versions
- Check Cursor documentation for your version

### Issue: playwright.mcp command not found
**Solution:**
- Ensure Node.js is installed: `node --version`
- Install MCP server: `npm install -g @modelcontextprotocol/server-playwright`
- Try using full path to npx in config

### Issue: Permission errors
**Solution:**
- On macOS/Linux: May need to grant browser automation permissions
- Run: `npx playwright install`
- Grant permissions in System Preferences

---

## 💡 Quick Alternative for NOW

Since setting up MCP might take time, here are immediate alternatives:

### Option A: I'll create a standalone Playwright script
```bash
# I can create a script that you run with:
node wordpress-automation.js
```

### Option B: Browser Automation Extension
- Use Selenium IDE Chrome extension
- Record actions manually
- Replay when needed

### Option C: WP-CLI (Command Line)
- Many WordPress actions can be done via CLI
- We can try installing WP-CLI

---

## 🎯 What Would You Like to Do?

Please choose:

1. **Try to set up playwright.mcp yourself** (follow instructions above)
2. **Create standalone Playwright automation scripts** (I'll make them now)
3. **Try WP-CLI approach** (command-line WordPress management)
4. **Manual guide** (I'll walk you through WordPress admin step-by-step)

Let me know your preference, and I'll help accordingly!

---

## 📚 Resources

- **MCP Documentation:** https://modelcontextprotocol.io/
- **Playwright Docs:** https://playwright.dev/
- **Cursor MCP Guide:** Check Cursor's official documentation
- **@modelcontextprotocol/server-playwright:** https://github.com/modelcontextprotocol/servers

---

**Note:** MCP is a relatively new feature, and availability/setup may vary by Cursor version.
