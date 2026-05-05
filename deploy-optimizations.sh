#!/bin/bash

# Safe Optimization Deployment Script
# Run this on your production server after uploading files

echo "=========================================="
echo "Safe Optimization Deployment"
echo "=========================================="
echo ""

# Check if we're in the right directory
if [ ! -f "artisan" ]; then
    echo "❌ Error: artisan file not found. Are you in the Laravel root directory?"
    exit 1
fi

echo "✅ Found Laravel installation"
echo ""

# Step 1: Update Composer Autoload
echo "📦 Step 1: Updating Composer autoload..."
composer dump-autoload --optimize
if [ $? -eq 0 ]; then
    echo "✅ Composer autoload updated"
else
    echo "❌ Failed to update composer autoload"
    exit 1
fi
echo ""

# Step 2: Clear Caches
echo "🧹 Step 2: Clearing caches..."
php artisan cache:clear
php artisan config:clear
php artisan view:clear
echo "✅ Caches cleared"
echo ""

# Step 3: Verify Files Exist
echo "📁 Step 3: Verifying new files..."
files=(
    "app/Helpers/ImageHelper.php"
    "app/Helpers/helpers.php"
    "app/Services/VotingOptimizationService.php"
    "resources/views/components/candidate-image.blade.php"
)

all_exist=true
for file in "${files[@]}"; do
    if [ -f "$file" ]; then
        echo "  ✅ $file"
    else
        echo "  ❌ $file (missing)"
        all_exist=false
    fi
done
echo ""

if [ "$all_exist" = false ]; then
    echo "⚠️  Warning: Some files are missing. Upload them before continuing."
    echo ""
fi

# Step 4: Test Helper Functions
echo "🧪 Step 4: Testing helper functions..."
php artisan tinker --execute="echo 'Helper test: ' . (function_exists('candidate_image') ? 'PASS' : 'FAIL') . PHP_EOL;"
echo ""

# Step 5: Optional - Restart Queue Workers
read -p "Do you use queue workers? (y/n): " -n 1 -r
echo ""
if [[ $REPLY =~ ^[Yy]$ ]]; then
    echo "🔄 Restarting queue workers..."
    php artisan queue:restart
    echo "✅ Queue workers restarted"
else
    echo "⏭️  Skipping queue restart"
fi
echo ""

# Summary
echo "=========================================="
echo "✅ Deployment Complete!"
echo "=========================================="
echo ""
echo "Next Steps:"
echo "1. Test the homepage"
echo "2. Test an active election page"
echo "3. Verify images display correctly"
echo "4. Test voting flow with a test account"
echo "5. Check admin panel"
echo ""
echo "Monitor logs for any errors:"
echo "  tail -f storage/logs/laravel.log"
echo ""
echo "If issues occur, run rollback:"
echo "  bash rollback-optimizations.sh"
echo ""
