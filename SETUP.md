# 成績查詢系統 - 完整項目文檔

## 項目概述

這是一個完整的全棧成績查詢系統項目，包含：
- **前端**: 響應式 HTML/CSS/JavaScript 界面
- **後端**: Laravel RESTful API 服務

## 目錄結構

```
practice/
├── hello.html              # 原始版本（使用本地模擬數據）
├── hello-api.html          # API 集成版本（連接到後端）
├── SETUP.md               # 本文件 - 項目設置說明
└── backend/               # Laravel 後端項目
    ├── app/
    │   ├── Models/        # 數據模型 (Student, Course, Grade)
    │   └── Http/
    │       ├── Controllers/  # 控制器 (GradeController, StudentController, CourseController)
    │       └── Middleware/   # 中間件 (CorsMiddleware)
    ├── routes/            # 路由定義 (api.php, web.php)
    ├── database/
    │   ├── migrations/    # 數據庫遷移文件
    │   └── seeders/       # 初始數據填充
    ├── config/            # 配置文件
    ├── composer.json      # PHP 依賴管理
    ├── .env.example       # 環境變數範例
    └── README.md          # 後端項目詳細文檔
```

## 快速開始

### 方案 A：使用前端本地模擬數據（快速測試）

1. 直接打開 `hello.html` 在瀏覽器中
2. 輸入學號 (S001, S002, S003) 查詢成績
3. 本地模擬數據，無需後端服務

**優點**: 無需安裝任何服務器，快速查看效果

### 方案 B：使用 Laravel 後端 + 前端 API 集成（完整開發）

#### 後端設置

1. **進入後端目錄**
   ```bash
   cd backend
   ```

2. **安裝 PHP 依賴**
   ```bash
   composer install
   ```

3. **配置環境變數**
   ```bash
   cp .env.example .env
   ```
   編輯 `.env` 文件，配置數據庫：
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=grade_system
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

4. **創建數據庫**
   使用 MySQL 客戶端：
   ```sql
   CREATE DATABASE grade_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. **生成應用密鑰**
   ```bash
   php artisan key:generate
   ```

6. **運行數據庫遷移**
   ```bash
   php artisan migrate
   ```

7. **填充初始數據**
   ```bash
   php artisan db:seed
   ```

8. **啟動開發服務器**
   ```bash
   php artisan serve
   ```
   服務器運行在 `http://localhost:8000`

#### 前端設置

1. 打開 `hello-api.html` 在瀏覽器中
2. 確保後端服務正在運行
3. 輸入學號查詢成績（實時從數據庫獲取）

## 使用說明

### 前端功能

- ✅ 學號查詢：輸入學號查詢對應學生成績
- ✅ 成績展示：顯示課程、學分、成績、等級、備註
- ✅ 統計信息：計算平均成績、總學分、修習科目數
- ✅ 錯誤提示：友好的錯誤信息提示
- ✅ 加載狀態：查詢過程中顯示加載指示

### 後端 API 端點

**查詢成績（核心功能）**
```
POST /api/grades/search
Content-Type: application/json

{
  "student_id": "S001"
}
```

**學生管理**
- `GET /api/students` - 所有學生列表
- `POST /api/students` - 新增學生
- `GET /api/students/{id}` - 特定學生詳情
- `PUT /api/students/{id}` - 修改學生信息
- `DELETE /api/students/{id}` - 刪除學生

**課程管理**
- `GET /api/courses` - 所有課程列表
- `POST /api/courses` - 新增課程
- `PUT /api/courses/{id}` - 修改課程
- `DELETE /api/courses/{id}` - 刪除課程

**成績管理**
- `POST /api/grades` - 添加成績
- `PUT /api/grades/{id}` - 修改成績

## 測試數據

系統預設包含 4 個測試學生及各科成績：

| 學號 | 姓名 | 班級 | 平均成績 | 科目數 |
|------|------|------|---------|--------|
| S001 | 王小明 | 資訊二甲 | 84.8 | 5 |
| S002 | 林小芬 | 資訊二乙 | 90.0 | 5 |
| S003 | 陳大衛 | 資訊二甲 | 72.5 | 4 |
| S004 | 李美婷 | 資訊二乙 | 85.5 | 6 |

## 成績等級標準

| 等級 | 分數範圍 | 評語 |
|------|---------|------|
| A | 85-100 | 優秀 |
| B | 75-84 | 良好 |
| C | 0-74 | 及格 |

## 技術棧

### 前端
- HTML5
- CSS3 (Grid, Flexbox, 漸層)
- Vanilla JavaScript (Fetch API)

### 後端
- PHP 8.1+
- Laravel 11
- MySQL/MariaDB
- Composer (PHP 依賴管理)

## 開發常用命令

### Laravel 命令

```bash
# 啟動開發服務器
php artisan serve

# 數據庫操作
php artisan migrate           # 運行遷移
php artisan migrate:fresh     # 重置數據庫
php artisan db:seed           # 填充初始數據
php artisan migrate:fresh --seed  # 重置並填充

# 清除緩存
php artisan cache:clear       # 應用緩存
php artisan view:clear        # 視圖緩存
php artisan route:clear       # 路由緩存

# 查看路由
php artisan route:list        # 列出所有路由

# 進入交互式命令行
php artisan tinker           # Laravel REPL

# 生成遷移文件
php artisan make:migration create_table_name

# 生成模型
php artisan make:model ModelName

# 生成控制器
php artisan make:controller ControllerName
```

## 常見問題

### Q: 訪問 hello-api.html 後顯示 "API 連接失敗"

**A:** 確保：
1. 後端服務已啟動：`php artisan serve`
2. 後端運行在 `http://localhost:8000`
3. 瀏覽器控制台 (F12) 中檢查是否有 CORS 錯誤
4. 檢查防火牆是否阻止了本地連接

### Q: 數據庫連接錯誤

**A:** 檢查：
1. MySQL 服務已啟動
2. `.env` 中的數據庫配置正確
3. 數據庫 `grade_system` 已創建
4. 用戶名和密碼正確

### Q: 遷移失敗

**A:** 
1. 確保數據庫已創建
2. 運行 `composer install` 安裝依賴
3. 檢查 PHP 版本 >= 8.1
4. 運行 `php artisan migrate:fresh` 重置

### Q: 修改代碼後仍然看不到變化

**A:** 清除緩存：
```bash
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

## API 調用示例

### 使用 curl

```bash
# 查詢成績
curl -X POST http://localhost:8000/api/grades/search \
  -H "Content-Type: application/json" \
  -d '{"student_id":"S001"}'

# 獲取所有學生
curl http://localhost:8000/api/students

# 獲取所有課程
curl http://localhost:8000/api/courses
```

### 使用 JavaScript

```javascript
const API_URL = 'http://localhost:8000/api';

// 查詢成績
fetch(`${API_URL}/grades/search`, {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({ student_id: 'S001' })
})
.then(res => res.json())
.then(data => {
  if (data.success) {
    console.log('學生:', data.data);
  } else {
    console.error('錯誤:', data.message);
  }
});

// 獲取所有學生
fetch(`${API_URL}/students`)
  .then(res => res.json())
  .then(data => console.log(data.data));
```

## 部署建議

### 開發環境
- 使用 `php artisan serve` 啟動開發服務器
- 前端使用任何 HTTP 服務器或直接打開 HTML 文件

### 生產環境
- 使用 Nginx 或 Apache 服務器託管 Laravel 應用
- 配置 `.env` 中 `APP_ENV=production`
- 生成應用密鑰：`php artisan key:generate`
- 執行優化命令：
  ```bash
  php artisan config:cache
  php artisan route:cache
  php artisan view:cache
  ```
- 前端靜態文件部署到獨立的 Web 服務器
- 配置正確的 CORS 源地址

## 貢獻指南

1. 修改代碼前先備份
2. 測試所有修改
3. 遵循現有代碼風格
4. 更新相關文檔

## 許可證

MIT

## 支持

- Laravel 官方文檔：https://laravel.com/docs
- MySQL 文檔：https://dev.mysql.com/doc/
- 前端 API 文檔：查看代碼註釋和本文件

---

**最後更新**: 2024年1月
**版本**: 1.0.0
