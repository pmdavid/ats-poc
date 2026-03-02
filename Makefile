init:
	@echo "🚀 Starting installation..."
	composer install
	npm install
	php artisan key:generate
	touch database/database.sqlite
	npm run build
	php artisan migrate:fresh --seed
	@echo "✅ Project ready"
