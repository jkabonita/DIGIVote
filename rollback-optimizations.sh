#!/bin/bash

# Rollback Script for Safe Optimizations
# Run this if you need to undo the changes

echo "=========================================="
echo "Rolling Back Optimizations"
echo "=========================================="
echo ""

read -p "Are you sure you want to rollback? (y/n): " -n 1 -r
echo ""
if [[ ! $REPLY =~ ^[Yy]$ ]]; then
    echo "Rollback cancelled."
    exit 0
fi

# Step 1: Remove new files
echo "🗑️  Step 1: Removing new files..."
rm -f app/Helpers/ImageHelper.php
rm -f app/Helpers/helpers.php
rm -f app/Services/VotingOptimizationService.php
rm -f resources/views/components/candidate-image.blade.php
echo "✅ New files removed"
echo ""

# Step 2: Restore composer.json (manual step)
echo "📝 Step 2: Restore composer.json"
echo "   You need to manually remove this from composer.json:"
echo '   "files": ["app/Helpers/helpers.php"]'
echo ""
read -p "Press Enter after you've edited composer.json..."
echo ""

# Step 3: Update composer
echo "📦 Step 3: Updating composer..."
composer dump-autoload --optimize
echo "✅ Composer updated"
echo ""

# Step 4: Restore ElectionCacheService (if using git)
if [ -d ".git" ]; then
    echo "🔄 Step 4: Restoring ElectionCacheService..."
    git checkout app/Services/ElectionCacheService.php
    echo "✅ ElectionCacheService restored"
else
    echo "⚠️  Step 4: No git repository found"
    echo "   Manually restore app/Services/ElectionCacheService.php from backup"
    read -p "Press Enter after restoring the file..."
fi
echo ""

# Step 5: Clear caches
echo "🧹 Step 5: Clearing caches..."
php artisan cache:clear
php artisan config:clear
php artisan view:clear
echo "✅ Caches cleared"
echo ""

echo "=========================================="
echo "✅ Rollback Complete!"
echo "=========================================="
echo ""
echo "Test your application to ensure it's working."
echo ""
