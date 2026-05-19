# API 快速參考指南

## 基礎信息

- **Base URL**: `http://localhost:8000/api`
- **Content-Type**: `application/json`
- **CORS**: 已啟用，允許所有來源

---

## 核心功能 - 成績查詢

### 1. 查詢學生成績 ⭐ 最重要

```
POST /grades/search
```

**請求示例：**
```json
{
  "student_id": "S001"
}
```

**成功響應 (200)：**
```json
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

**錯誤響應 (404)：**
```json
{
  "success": false,
  "message": "查無此學號：S999"
}
```

---

## 學生管理

### 1. 獲取所有學生

```
GET /students
```

**響應：**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "student_id": "S001",
      "name": "王小明",
      "class": "資訊二甲",
      "email": "wang@example.com",
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    }
  ]
}
```

### 2. 新增學生

```
POST /students
```

**請求：**
```json
{
  "student_id": "S005",
  "name": "張三",
  "class": "資訊二甲",
  "email": "zhang@example.com"
}
```

**響應 (201)：**
```json
{
  "success": true,
  "message": "學生新增成功",
  "data": {
    "student_id": "S005",
    "name": "張三",
    "class": "資訊二甲",
    "email": "zhang@example.com"
  }
}
```

### 3. 獲取特定學生

```
GET /students/{id}
```

**示例：** `GET /students/1`

### 4. 更新學生資訊

```
PUT /students/{id}
```

**請求：**
```json
{
  "name": "王小明_更新",
  "class": "資訊三甲"
}
```

### 5. 刪除學生

```
DELETE /students/{id}
```

---

## 課程管理

### 1. 獲取所有課程

```
GET /courses
```

**響應：**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "course_name": "程式設計",
      "credits": 3,
      "department": "資訊系",
      "created_at": "2024-01-01T00:00:00.000000Z",
      "updated_at": "2024-01-01T00:00:00.000000Z"
    }
  ]
}
```

### 2. 新增課程

```
POST /courses
```

**請求：**
```json
{
  "course_name": "人工智能基礎",
  "credits": 3,
  "department": "資訊系"
}
```

### 3. 更新課程

```
PUT /courses/{id}
```

### 4. 刪除課程

```
DELETE /courses/{id}
```

---

## 成績管理

### 1. 獲取所有學生成績統計

```
GET /grades/all
```

### 2. 獲取特定學生的成績詳細

```
GET /students/{id}/grades
```

### 3. 添加成績

```
POST /grades
```

**請求：**
```json
{
  "student_id": 1,
  "course_id": 1,
  "score": 85
}
```

### 4. 更新成績

```
PUT /grades/{id}
```

**請求：**
```json
{
  "score": 88
}
```

---

## 錯誤碼

| 狀態碼 | 說明 |
|--------|------|
| 200 | 成功 |
| 201 | 成功創建 |
| 400 | 請求錯誤（驗證失敗） |
| 404 | 資源不存在 |
| 500 | 服務器錯誤 |

---

## 測試數據

預設提供 4 個測試學生：

- **S001** - 王小明 (資訊二甲)
- **S002** - 林小芬 (資訊二乙)
- **S003** - 陳大衛 (資訊二甲)
- **S004** - 李美婷 (資訊二乙)

---

## 使用 curl 進行測試

```bash
# 查詢成績
curl -X POST http://localhost:8000/api/grades/search \
  -H "Content-Type: application/json" \
  -d '{"student_id":"S001"}'

# 獲取所有學生
curl http://localhost:8000/api/students

# 獲取某個學生的成績
curl http://localhost:8000/api/students/1/grades

# 新增學生
curl -X POST http://localhost:8000/api/students \
  -H "Content-Type: application/json" \
  -d '{
    "student_id":"S005",
    "name":"新學生",
    "class":"資訊二甲",
    "email":"new@example.com"
  }'

# 新增課程
curl -X POST http://localhost:8000/api/courses \
  -H "Content-Type: application/json" \
  -d '{
    "course_name":"機器學習",
    "credits":3,
    "department":"資訊系"
  }'

# 添加成績
curl -X POST http://localhost:8000/api/grades \
  -H "Content-Type: application/json" \
  -d '{
    "student_id":1,
    "course_id":1,
    "score":92
  }'

# 更新成績
curl -X PUT http://localhost:8000/api/grades/1 \
  -H "Content-Type: application/json" \
  -d '{"score":95}'
```

---

## 使用 JavaScript/Fetch 進行測試

```javascript
const API = 'http://localhost:8000/api';

// 查詢成績
async function searchGrade(studentId) {
  const res = await fetch(`${API}/grades/search`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ student_id: studentId })
  });
  return await res.json();
}

// 獲取所有學生
async function getAllStudents() {
  const res = await fetch(`${API}/students`);
  return await res.json();
}

// 測試
searchGrade('S001').then(data => console.log(data));
getAllStudents().then(data => console.log(data));
```

---

## 常見問題

**Q: 如何修改 CORS 源地址？**

編輯 `app/Http/Middleware/CorsMiddleware.php` 中的：
```php
$response->header('Access-Control-Allow-Origin', 'http://your-frontend-url');
```

**Q: 為什麼收到 CORS 錯誤？**

確保：
1. 後端服務正在運行
2. 前端請求的 URL 與後端配置一致
3. 瀏覽器控制台查看詳細錯誤信息

**Q: 成績查詢記錄不存在？**

執行以下命令重新初始化數據：
```bash
php artisan migrate:fresh --seed
```

---

**版本**: 1.0.0
**最後更新**: 2024年1月
