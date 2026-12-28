使用 laravel 13 + php 8.5 + MySQL 8

# 安裝流程
1. cp .env.example .env

   修改 .env 相關參數
   1. APP_NAME
   2. APP_URL
   3. APP_BACKSTAGE_URL
   4. DB_CONNECTION
   5. DB_HOST
   6. DB_PORT
   7. DB_DATABASE
   8. DB_USERNAME
   9. DB_PASSWORD
   10. L5_SWAGGER_SERVER_DOMAIN_DEFAULT (若需要 api 文件再填即可)
   11. L5_SWAGGER_SERVER_DOMAINS (若需要 api 文件再填即可)
   12. PASSPORT_ACCESS_TOKEN_LIFETIME (登入時效)
   13. TENANT_ENABLE (如果需要多資料庫)
   14. FILE_PATH (若環境為 window 請修改相對應的路徑)
   15. BACKUP_PATH (若環境為 window 請修改相對應的路徑)
   16. SUPER_ADMIN_ACCOUNT (超級管理員帳號)
   17. SUPER_ADMIN_RE486 (超級管理員密碼，必填，未設定時執行 db:seed 會報錯)

2. composer install
3. php artisan key:generate
4. php artisan migrate
5. 多資料庫的話執行

   php artisan migrate --database=tenant --path=database/migrations/tenants
6. php artisan passport:keys
7. php artisan passport:client --personal 

   What should we name the personal access client?

   "Api Personal Access Client"
   
8. php artisan ciphersweet:generate-key
9. php artisan db:seed
10. php artisan storage:link
11. php artisan ckfinder:download
12. npm install
13. npm run build

# 需要安裝 wkhtmltopdf 軟體

軟體位置: https://wkhtmltopdf.org/downloads.html

# 若有需要 swagger 文件再安裝
1. npm install -g @apidevtools/swagger-cli
2. swagger-cli bundle storage/api-docs/backstage/src/api.yaml --outfile storage/api-docs/backstage/dist/api.yaml --type yaml
3. swagger-cli bundle storage/api-docs/common/src/api.yaml --outfile storage/api-docs/common/dist/api.yaml --type yaml
