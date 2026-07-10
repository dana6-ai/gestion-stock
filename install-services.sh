#!/bin/bash

echo "🔧 Installation et configuration des services PHP..."

# Version PHP
PHP_VERSION=$(php -r "echo PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION;")
echo "Version PHP : $PHP_VERSION"

# 1. Installer intl
echo "📦 Installation de intl..."
sudo apt update
sudo apt install php${PHP_VERSION}-intl -y

# 2. Installer PHP-FPM si non présent
if ! sudo systemctl list-units --type=service | grep -q "php${PHP_VERSION}-fpm"; then
    echo "📦 Installation de PHP-FPM..."
    sudo apt install php${PHP_VERSION}-fpm -y
fi

# 3. Redémarrer les services
echo "🔄 Redémarrage des services..."
sudo systemctl restart php${PHP_VERSION}-fpm 2>/dev/null || echo "⚠️ Service php${PHP_VERSION}-fpm non trouvé"
sudo systemctl restart apache2

# 4. Vérification
echo ""
echo "✅ Vérification :"
php -m | grep intl && echo "✅ intl installé" || echo "❌ intl non trouvé"

echo ""
echo "📊 Vérification MySQL :"
php artisan db:show

echo ""
echo "🌐 Lance : php artisan serve"
