# حل مشكلة "Invalid character in header content"

## المشكلة

خطأ `Invalid character in header content ["Authorization"]` يحدث عادة بسبب:

1. أحرف خاصة في header
2. مسافات زائدة
3. تنسيق خاطئ للـ Authorization header

## الحلول

### 1. تأكد من تنسيق Authorization header الصحيح

```
Authorization: Bearer YOUR_JWT_TOKEN
```

**❌ خاطئ:**

```
Authorization: Bearer  YOUR_JWT_TOKEN  (مسافات زائدة)
Authorization: bearer YOUR_JWT_TOKEN  (حروف صغيرة)
Authorization: YOUR_JWT_TOKEN  (بدون Bearer)
```

**✅ صحيح:**

```
Authorization: Bearer YOUR_JWT_TOKEN
```

### 2. أمثلة صحيحة لـ cURL

#### تسجيل الدخول أولاً:

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"admin@example.com\",\"password\":\"password\"}"
```

#### استخدام الـ token (استبدل YOUR_JWT_TOKEN بالـ token الفعلي):

```bash
curl -X GET http://localhost:8000/api/me \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

### 3. اختبار سريع

#### 1. تسجيل الدخول:

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"admin@example.com\",\"password\":\"password\"}"
```

#### 2. نسخ الـ token من الاستجابة

```json
{
    "message": "Login successful",
    "user": {...},
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "token_type": "bearer"
}
```

#### 3. استخدام الـ token:

```bash
curl -X GET http://localhost:8000/api/me \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
```

### 4. استخدام Postman

#### إعداد Environment:

1. أنشئ Environment جديد
2. أضف متغير `base_url` = `http://localhost:8000`
3. أضف متغير `token` = (اتركه فارغاً)

#### تسجيل الدخول:

1. Method: POST
2. URL: `{{base_url}}/api/login`
3. Headers: `Content-Type: application/json`
4. Body: JSON

```json
{
    "email": "admin@example.com",
    "password": "password"
}
```

#### في Tests tab، أضف:

```javascript
if (pm.response.code === 200) {
    const response = pm.response.json();
    pm.environment.set("token", response.token);
}
```

#### استخدام الـ token:

1. Headers: `Authorization: Bearer {{token}}`

### 5. نصائح إضافية

1. **تأكد من عدم وجود مسافات زائدة** في بداية أو نهاية الـ token
2. **استخدم Bearer بحرف B كبير** ومسافة واحدة فقط
3. **تأكد من صحة الـ token** - يجب أن يكون من استجابة تسجيل الدخول
4. **تجنب نسخ/لصق الـ token** مع مسافات إضافية

### 6. اختبار سريع للتحقق

```bash
# 1. تسجيل الدخول
TOKEN=$(curl -s -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"admin@example.com\",\"password\":\"password\"}" | \
  grep -o '"token":"[^"]*"' | cut -d'"' -f4)

# 2. استخدام الـ token
curl -X GET http://localhost:8000/api/me \
  -H "Authorization: Bearer $TOKEN"
```

هذا سيقوم بحفظ الـ token تلقائياً واستخدامه في الطلب التالي.

