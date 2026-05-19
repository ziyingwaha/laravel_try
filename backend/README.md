# 成績查詢系統 - Laravel 後端

一個完整的成績查詢系統 RESTful API，使用 Laravel 框架開發。

## 項目結構

```
backend/
├── app/
│   ├── Models/
│   │   ├── Student.php       # 學生模型
│   │   ├── Course.php        # 課程模型
│   │   └── Grade.php         # 成績模型
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── GradeController.php      # 成績控制器
│   │   │   ├── StudentController.php    # 學生控制器
│   │   │   └── CourseController.php     # 課程控制器
│   │   └── Middleware/
│   │       └── CorsMiddleware.php       # 跨域中間件
├── routes/
│   ├── api.php               # API 路由定義
│   └── web.php               # Web 路由
├── database/
│   ├── migrations/           # 數據庫遷移
│   └── seeders/              # 數據庫填充
├── config/                   # 配置文件
├── composer.json             # PHP 依賴管理
└── .env.example             # 環境變數範例
```

## 安裝步驟

### 1. 環境要求

- PHP >= 8.1
- Composer
- MySQL 5.7+ 或 MariaDB
- Node.js (可選，用於編譯前端資源)

### 2. 克隆或下載項目

```bash
cd backend
```

### 3. 安裝依賴

```bash
composer install
```

### 4. 環境配置

```bash
# 複製 .env 文件
cp .env.example .env

# 生成應用密鑰
php artisan key:generate
```

編輯 `.env` 文件，配置數據庫連接：

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=grade_system
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. 創建數據庫

使用 MySQL 客戶端創建數據庫：

```sql
CREATE DATABASE grade_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. 運行遷移和填充

```bash
# 運行數據庫遷移
php artisan migrate

# 填充初始數據
php artisan db:seed
```

### 7. 啟動開發服務器

```bash
php artisan serve
```

服務器將運行在 `http://localhost:8000`

## API 端點

### 成績查詢（主要功能）

**查詢學生成績**

```
POST /api/grades/search
Content-Type: application/json

{
  "student_id": "S001"
}

Response:
{
  "success": true,
  "data": {
    "student_id": "S001",
    "name": "王小明",
    "class": "資訊二甲",
    "email": "wang@example.com",
    "grades": [
      {
        "id": 1,
        "course": "程式設計",
        "credits": 3,
        "score": 85,
        "grade": "A",
        "remark": "優秀"
      }
    ],
    "statistics": {
      "average_grade": 84.8,
      "total_credits": 14,
      "course_count": 5
    }
  }
}
```

### 學生管理

- `GET /api/students` - 獲取所有學生
- `POST /api/students` - 新增學生
- `GET /api/students/{id}` - 獲取特定學生
- `PUT /api/students/{id}` - 更新學生資訊
- `DELETE /api/students/{id}` - 刪除學生
- `GET /api/students/{id}/grades` - 獲取學生成績明細

### 課程管理

- `GET /api/courses` - 獲取所有課程
- `POST /api/courses` - 新增課程
- `PUT /api/courses/{id}` - 更新課程
- `DELETE /api/courses/{id}` - 刪除課程

### 成績管理

- `GET /api/grades/all` - 獲取所有學生的成績統計
- `POST /api/grades` - 新增成績
- `PUT /api/grades/{id}` - 更新成績

## 測試數據

系統預設包含以下測試賬號：

- **S001** - 王小明 (資訊二甲)
- **S002** - 林小芬 (資訊二乙)
- **S003** - 陳大衛 (資訊二甲)
- **S004** - 李美婷 (資訊二乙)

## 數據模型

### Student (學生)
- id: 主鍵
- student_id: 學號 (唯一)
- name: 姓名
- class: 班級
- email: 電子郵件
- relationships: hasMany(grades)

### Course (課程)
- id: 主鍵
- course_name: 課程名稱
- credits: 學分
- department: 系別
- relationships: hasMany(grades)

### Grade (成績)
- id: 主鍵
- student_id: 學生 ID
- course_id: 課程 ID
- score: 成績 (0-100)
- relationships: belongsTo(Student), belongsTo(Course)

## 成績等級

- **A (85-100)**: 優秀
- **B (75-84)**: 良好
- **C (0-74)**: 及格

## 跨域設置

系統已配置 CORS 中間件，允許來自任何源的請求。如需限制來源，編輯 [CorsMiddleware.php](app/Http/Middleware/CorsMiddleware.php)：

```php
$response->header('Access-Control-Allow-Origin', 'http://your-frontend-url');
```

## 前端集成

前端可以通過以下 URL 調用 API：

```javascript
const API_URL = 'http://localhost:8000/api';

// 查詢成績
fetch(`${API_URL}/grades/search`, {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({ student_id: 'S001' })
})
.then(res => res.json())
.then(data => console.log(data));
```

## 常用命令

```bash
# 清除應用緩存
php artisan cache:clear

# 清除視圖緩存
php artisan view:clear

# 重置數據庫
php artisan migrate:fresh --seed

# 查看所有路由
php artisan route:list

# 進入 Tinker (交互式命令行)
php artisan tinker
```

## 故障排除

### 問題：500 Internal Server Error

1. 檢查 `.env` 文件配置
2. 確保數據庫已創建並連接正確
3. 運行遷移：`php artisan migrate`
4. 清除緩存：`php artisan cache:clear`

### 問題：CORS 錯誤

確保 CorsMiddleware 已正確配置，並在 HTTP kernel 中註冊

### 問題：數據庫連接

驗證 MySQL 服務正在運行，用戶名和密碼正確

## 許可證

MIT

## 支持

如有任何問題，請查看 Laravel 官方文檔：https://laravel.com/docs
