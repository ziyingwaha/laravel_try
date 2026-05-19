# 📚 成績查詢系統 - 完整項目

> 一個現代化的全棧成績查詢系統，包含響應式前端和 RESTful 後端 API

## 🎯 項目概覽

此項目演示了如何構建一個完整的教育管理系統，涵蓋：

- **前端**: 現代化的 HTML5/CSS3/JavaScript 界面
- **後端**: Laravel RESTful API 服務
- **數據庫**: MySQL 結構化數據管理
- **集成**: 前後端無縫協作

---

## 📁 項目結構

```
practice/
│
├── 📄 hello.html              ⭐ 前端 - 本地模擬版本
│   └── 快速演示，無需後端服務
│
├── 📄 hello-api.html          ⭐ 前端 - API 集成版本
│   └── 連接 Laravel 後端，實時數據查詢
│
├── 📄 api-test.html           🔧 API 測試工具
│   └── 完整的 API 端點測試界面
│
├── 📄 SETUP.md                📖 安裝和設置指南
├── 📄 API_REFERENCE.md        📚 API 完整參考文檔
├── 📄 README.md               📋 項目說明（本文件）
│
└── backend/                   🔧 Laravel 後端項目
    │
    ├── app/
    │   ├── Models/            📦 數據模型
    │   │   ├── Student.php       # 學生模型
    │   │   ├── Course.php        # 課程模型
    │   │   └── Grade.php         # 成績模型
    │   │
    │   └── Http/
    │       ├── Controllers/    🎮 控制器
    │       │   ├── GradeController.php
    │       │   ├── StudentController.php
    │       │   └── CourseController.php
    │       │
    │       └── Middleware/     🔐 中間件
    │           └── CorsMiddleware.php
    │
    ├── routes/                🛣️  路由定義
    │   ├── api.php               # API 路由
    │   └── web.php               # Web 路由
    │
    ├── database/
    │   ├── migrations/        🗄️  數據庫遷移
    │   │   ├── create_students_table.php
    │   │   ├── create_courses_table.php
    │   │   └── create_grades_table.php
    │   │
    │   ├── seeders/           📊 初始數據填充
    │   │   └── DatabaseSeeder.php
    │   │
    │   └── factories/         🏭 數據工廠
    │
    ├── config/                ⚙️  配置文件
    │   ├── app.php
    │   └── database.php
    │
    ├── composer.json          📦 PHP 依賴
    ├── .env.example           🔐 環境變數範例
    ├── .gitignore            🚫 Git 忽略規則
    ├── Kernel.php            🔌 HTTP 核心
    └── README.md             📘 後端詳細文檔
```

---

## 🚀 快速開始

### 選項 1：快速演示（推薦新手）

直接在瀏覽器中打開 **`hello.html`**，無需任何配置：

```bash
# Windows: 直接雙擊文件或
start hello.html

# Mac/Linux: 
open hello.html
# 或
firefox hello.html
```

✅ 優點：
- 無需安裝任何軟件
- 無需配置數據庫
- 立即可用
- 包含 4 個測試學生的模擬數據

❌ 限制：
- 數據本地存儲在內存中，刷新後重置
- 無法修改或持久化數據

---

### 選項 2：完整開發環境（推薦開發者）

#### 前置要求

- PHP >= 8.1
- Composer
- MySQL 5.7+
- 命令行工具

#### 步驟 1：後端設置

```bash
# 1. 進入後端目錄
cd backend

# 2. 安裝依賴
composer install

# 3. 複製環境配置
cp .env.example .env

# 4. 生成應用密鑰
php artisan key:generate

# 5. 創建數據庫
# 使用 MySQL 客戶端執行：
# CREATE DATABASE grade_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 6. 運行遷移和填充
php artisan migrate
php artisan db:seed

# 7. 啟動開發服務器
php artisan serve
```

服務器將運行在 `http://localhost:8000`

#### 步驟 2：前端使用

打開瀏覽器訪問 **`hello-api.html`** 或使用 API 測試工具 **`api-test.html`**

---

## 📊 數據模型

### Student (學生)
```
- id: 主鍵
- student_id: 學號 (唯一)
- name: 姓名
- class: 班級
- email: 電子郵件
- 關係: hasMany(grades)
```

### Course (課程)
```
- id: 主鍵
- course_name: 課程名稱
- credits: 學分
- department: 系別
- 關係: hasMany(grades)
```

### Grade (成績)
```
- id: 主鍵
- student_id: 學生 ID (外鍵)
- course_id: 課程 ID (外鍵)
- score: 成績 (0-100)
- 關係: belongsTo(Student), belongsTo(Course)
```

---

## 🔌 API 端點

### 核心功能 ⭐

```
POST /api/grades/search
查詢學生成績（最重要的功能）

請求：
{
  "student_id": "S001"
}

響應：
{
  "success": true,
  "data": {
    "student_id": "S001",
    "name": "王小明",
    "grades": [...],
    "statistics": {
      "average_grade": 84.8,
      "total_credits": 14,
      "course_count": 5
    }
  }
}
```

### 完整 API 列表

更詳細的 API 文檔請參考 **`API_REFERENCE.md`**

```
學生管理：
  GET    /api/students           - 所有學生
  POST   /api/students           - 新增學生
  GET    /api/students/{id}      - 特定學生
  PUT    /api/students/{id}      - 更新學生
  DELETE /api/students/{id}      - 刪除學生

課程管理：
  GET    /api/courses            - 所有課程
  POST   /api/courses            - 新增課程
  PUT    /api/courses/{id}       - 更新課程
  DELETE /api/courses/{id}       - 刪除課程

成績管理：
  POST   /api/grades             - 添加成績
  PUT    /api/grades/{id}        - 修改成績
  GET    /api/students/{id}/grades - 學生成績詳情
```

---

## 🎨 功能特性

### 前端特性

✨ **界面設計**
- 現代化漸層背景
- 響應式佈局 (Mobile-First)
- 卡片式設計
- 平滑動畫和過渡

📋 **功能**
- 學號查詢
- 成績表展示
- 成績統計（平均分、總學分、課程數）
- 成績分級（A/B/C）
- 錯誤提示和加載狀態
- API 連接狀態指示

🔒 **安全**
- 輸入驗證
- CORS 支持
- 錯誤處理

### 後端特性

🏗️ **架構**
- MVC 設計模式
- RESTful API 規範
- 中間件機制
- 依賴注入

📦 **功能**
- ORM 關係映射
- 數據驗證
- 錯誤處理
- 日期管理

🔐 **安全**
- CORS 中間件
- 輸入驗證
- 外鍵約束

---

## 📖 文檔

| 文件 | 描述 |
|------|------|
| [SETUP.md](SETUP.md) | 詳細的安裝和配置指南 |
| [API_REFERENCE.md](API_REFERENCE.md) | 完整的 API 端點參考 |
| [backend/README.md](backend/README.md) | 後端項目文檔 |

---

## 🧪 測試數據

系統預設包含 4 個測試學生：

| 學號 | 姓名 | 班級 | 平均成績 | 科目 |
|------|------|------|---------|------|
| S001 | 王小明 | 資訊二甲 | 84.8 | 5 |
| S002 | 林小芬 | 資訊二乙 | 90.0 | 5 |
| S003 | 陳大衛 | 資訊二甲 | 72.5 | 4 |
| S004 | 李美婷 | 資訊二乙 | 85.5 | 6 |

---

## 🛠️ 開發

### 常用命令

```bash
# Laravel 命令
php artisan serve              # 啟動開發服務器
php artisan migrate            # 運行遷移
php artisan db:seed            # 填充數據
php artisan cache:clear        # 清除緩存
php artisan route:list         # 查看所有路由
php artisan tinker             # 交互式命令行

# Composer 命令
composer install               # 安裝依賴
composer update                # 更新依賴
```

### 測試 API

#### 使用 curl

```bash
curl -X POST http://localhost:8000/api/grades/search \
  -H "Content-Type: application/json" \
  -d '{"student_id":"S001"}'
```

#### 使用 API 測試工具

打開瀏覽器訪問 **`api-test.html`** - 完整的圖形化 API 測試界面

---

## 🐛 常見問題

### Q: 訪問 hello-api.html 時顯示 "API 連接失敗"

**A:** 確保：
1. 後端服務已啟動：`php artisan serve`
2. 後端運行在 `http://localhost:8000`
3. 檢查瀏覽器控制台 (F12) 的 CORS 錯誤

### Q: 數據庫連接失敗

**A:** 檢查：
1. MySQL 服務已啟動
2. `.env` 數據庫配置正確
3. 數據庫已創建

### Q: 遷移失敗

**A:** 
1. 確保數據庫已創建
2. 運行 `php artisan migrate:fresh` 重置
3. 執行 `php artisan db:seed` 填充數據

---

## 📝 代碼示例

### 前端 - 查詢成績

```javascript
const API_URL = 'http://localhost:8000/api';

async function searchGrades(studentId) {
  const response = await fetch(`${API_URL}/grades/search`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ student_id: studentId })
  });
  
  const data = await response.json();
  
  if (data.success) {
    console.log('學生:', data.data.name);
    console.log('平均成績:', data.data.statistics.average_grade);
  }
}
```

### 後端 - 模型關係

```php
// Student.php - 獲取學生成績
public function grades()
{
    return $this->hasMany(Grade::class);
}

// 計算平均成績
public function getAverageGrade()
{
    // 加權平均 = (分數 × 學分) / 總學分
    $total = 0;
    foreach ($this->grades as $grade) {
        $total += $grade->score * $grade->course->credits;
    }
    return $total / $this->getTotalCredits();
}
```

---

## 🎓 學習價值

此項目展示了：

✅ **前端技術**
- 現代化 UI 設計
- 異步編程 (Fetch API)
- DOM 操作和事件處理

✅ **後端技術**
- Laravel 框架使用
- RESTful API 設計
- 數據庫關係映射 (ORM)
- 中間件和路由

✅ **數據庫**
- 關係數據庫設計
- 外鍵和索引
- 數據遷移和填充

✅ **軟件工程**
- MVC 設計模式
- 分層架構
- 代碼組織和可維護性

---

## 📚 推薦延伸

可以基於此項目進行的擴展：

1. **身份驗證**: 添加用戶登錄和權限管理
2. **成績導入**: 支持 CSV 批量導入成績
3. **數據導出**: 導出成績報表到 PDF/Excel
4. **時間序列**: 記錄成績歷史和進度跟踪
5. **通知系統**: 成績發佈時發送郵件通知
6. **移動應用**: Vue.js/React 前端或原生應用
7. **部署**: Docker 容器化和云端部署

---

## 📄 許可證

MIT License - 可自由使用和修改

---

## 🤝 支持

- 📚 [Laravel 官方文檔](https://laravel.com/docs)
- 🔗 [MySQL 文檔](https://dev.mysql.com/doc/)
- 📖 項目文檔：[SETUP.md](SETUP.md), [API_REFERENCE.md](API_REFERENCE.md)

---

## 版本信息

- **版本**: 1.0.0
- **PHP 版本**: 8.1+
- **Laravel 版本**: 11
- **MySQL 版本**: 5.7+
- **最後更新**: 2024年1月

---

## 快速鏈接

| 功能 | 文件 |
|------|------|
| 快速演示 | [hello.html](hello.html) |
| API 集成版 | [hello-api.html](hello-api.html) |
| API 測試 | [api-test.html](api-test.html) |
| 安裝指南 | [SETUP.md](SETUP.md) |
| API 文檔 | [API_REFERENCE.md](API_REFERENCE.md) |
| 後端代碼 | [backend/](backend/) |

---

**祝您使用愉快！如有問題，請查閱相應文檔或檢查錯誤日誌。** 🎉
