#!/bin/bash

echo "🚀 Starting Laravel Dashboard Setup..."
echo ""

# Check if Docker is running
if ! docker info > /dev/null 2>&1; then
    echo "❌ Docker is not running. Please start Docker first."
    exit 1
fi

# Copy environment file
if [ ! -f .env ]; then
    echo "📝 Copying .env.docker to .env..."
    cp .env.docker .env
else
    echo "✓ .env file already exists"
fi

# Start Docker containers
echo ""
echo "🐳 Starting Docker containers..."
docker-compose up -d

# Wait for MySQL to be ready
echo ""
echo "⏳ Waiting for MySQL to be ready..."
sleep 10

# Install Composer dependencies
echo ""
echo "📦 Installing Composer dependencies..."
docker exec laravel_app composer install --no-interaction

# Generate application key if not set
echo ""
echo "🔑 Generating application key..."
docker exec laravel_app php artisan key:generate --force

# Run migrations
echo ""
echo "🗄️  Running database migrations..."
docker exec laravel_app php artisan migrate --force

# Create storage link
echo ""
echo "🔗 Creating storage link..."
docker exec laravel_app php artisan storage:link

# Fix permissions
echo ""
echo "🔧 Fixing permissions..."
docker exec laravel_app chmod -R 777 storage bootstrap/cache

# Install Node dependencies and build assets
echo ""
echo "📦 Installing Node dependencies..."
docker exec laravel_node npm install

echo ""
echo "✅ Setup completed successfully!"
echo ""
echo "📍 Your application is now available at:"
echo "   🌐 http://localhost:8000"
echo ""
echo "📝 Next steps:"
echo "   1. Open http://localhost:8000 in your browser"
echo "   2. Register a new account"
echo "   3. Start using the CRUD features!"
echo ""
echo "🛠️  Useful commands:"
echo "   • View logs: docker-compose logs -f"
echo "   • Stop app: docker-compose down"
echo "   • Enter container: docker exec -it laravel_app bash"
echo ""
