#!/bin/bash

# Setup script for Catrack Entertainment Social Media Manager
# This script helps you get started quickly

echo "=========================================="
echo "🎵 Catrack Entertainment"
echo "AI Social Media Manager - Setup"
echo "=========================================="
echo ""

# Check Python version
echo "📋 Checking Python version..."
python_version=$(python3 --version 2>&1 | grep -oP '\d+\.\d+')
required_version="3.9"

if [ "$(printf '%s\n' "$required_version" "$python_version" | sort -V | head -n1)" != "$required_version" ]; then 
    echo "❌ Python 3.9+ required. You have Python $python_version"
    exit 1
fi
echo "✅ Python $python_version found"
echo ""

# Create virtual environment
echo "📦 Creating virtual environment..."
if [ ! -d "venv" ]; then
    python3 -m venv venv
    echo "✅ Virtual environment created"
else
    echo "✅ Virtual environment already exists"
fi
echo ""

# Activate virtual environment
echo "🔌 Activating virtual environment..."
source venv/bin/activate
echo "✅ Virtual environment activated"
echo ""

# Install dependencies
echo "📥 Installing dependencies..."
pip install --upgrade pip > /dev/null 2>&1
pip install -r requirements.txt
echo "✅ Dependencies installed"
echo ""

# Create config file
echo "⚙️  Setting up configuration..."
if [ ! -f "config.py" ]; then
    cp config.example.py config.py
    echo "✅ config.py created from template"
    echo "⚠️  Remember to edit config.py with your API keys!"
else
    echo "✅ config.py already exists"
fi
echo ""

# Create .env file
if [ ! -f ".env" ]; then
    cp .env.example .env
    echo "✅ .env created from template"
    echo "⚠️  Remember to edit .env with your credentials!"
else
    echo "✅ .env already exists"
fi
echo ""

# Create necessary directories
echo "📁 Creating directories..."
mkdir -p logs
mkdir -p uploads
echo "✅ Directories created"
echo ""

# Setup complete
echo "=========================================="
echo "✅ Setup Complete!"
echo "=========================================="
echo ""
echo "🚀 Next Steps:"
echo ""
echo "1. Edit your configuration:"
echo "   nano config.py    (or use your favorite editor)"
echo "   nano .env"
echo ""
echo "2. Add your API keys:"
echo "   - OpenAI API key"
echo "   - Facebook credentials"
echo "   - Instagram credentials"
echo ""
echo "3. Start the dashboard:"
echo "   python dashboard.py"
echo ""
echo "4. Access at:"
echo "   http://localhost:5000"
echo ""
echo "5. Default login:"
echo "   Username: admin"
echo "   Password: catrack2024"
echo "   (Change these in production!)"
echo ""
echo "📖 Documentation:"
echo "   - README.md - Full documentation"
echo "   - QUICK_START.md - Quick start guide"
echo "   - PROJECT_SUMMARY.md - Project overview"
echo ""
echo "💡 Try the example:"
echo "   python example_usage.py"
echo ""
echo "🆘 Need help?"
echo "   Email: web-support@catrack.com"
echo ""
echo "=========================================="
echo "Happy posting! 🎵🎬✨"
echo "=========================================="
