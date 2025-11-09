# دليل اختبار API - نظام الأدوار

## خطوات التشغيل

### 1. تشغيل Migration

```bash
php artisan migrate
```

### 2. تشغيل Seeder

```bash
php artisan db:seed
```

### 3. تشغيل الخادم

```bash
php artisan serve
```

## اختبار API باستخدام cURL

### 1. تسجيل الدخول كمسؤول

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"admin@example.com\",\"password\":\"password\"}"
```

### 2. تسجيل الدخول كمستخدم عادي

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"user@example.com\",\"password\":\"password\"}"
```

### 3. تسجيل مستخدم جديد

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d "{\"name\":\"مستخدم جديد\",\"email\":\"newuser@example.com\",\"password\":\"password\",\"password_confirmation\":\"password\",\"role\":\"user\"}"
```

### 4. الوصول إلى مسار محمي (استخدم الـ token من تسجيل الدخول)

```bash
# استبدل YOUR_JWT_TOKEN بالـ token الفعلي من تسجيل الدخول
curl -X GET http://localhost:8000/api/me \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

### 5. الوصول إلى لوحة تحكم المسؤول

```bash
curl -X GET http://localhost:8000/api/admin/dashboard \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

### 6. الوصول إلى ملف المستخدم

```bash
curl -X GET http://localhost:8000/api/user/profile \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

### 7. الوصول إلى مسار مشترك

```bash
curl -X GET http://localhost:8000/api/shared \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

### 8. تسجيل الخروج

```bash
curl -X POST http://localhost:8000/api/logout \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

## اختبار API باستخدام Postman

### إعداد Environment Variables

1. أنشئ Environment جديد في Postman
2. أضف المتغيرات التالية:
    - `base_url`: `http://localhost:8000`
    - `token`: (اتركه فارغاً، سيتم ملؤه تلقائياً)

### تسجيل الدخول

1. **Method**: POST
2. **URL**: `{{base_url}}/api/login`
3. **Headers**:
    - `Content-Type`: `application/json`
4. **Body** (raw JSON):

```json
{
    "email": "admin@example.com",
    "password": "password"
}
```

### حفظ الـ Token

1. في Tests tab، أضف الكود التالي:

```javascript
if (pm.response.code === 200) {
    const response = pm.response.json();
    pm.environment.set("token", response.token);
}
```

### استخدام الـ Token في الطلبات المحمية

1. **Headers**:
    - `Authorization`: `Bearer {{token}}`

## أمثلة على الاستجابات

### تسجيل الدخول الناجح

```json
{
    "message": "Login successful",
    "user": {
        "id": 1,
        "name": "المدير العام",
        "email": "admin@example.com",
        "role": "admin",
        "created_at": "2024-01-15T10:00:00.000000Z",
        "updated_at": "2024-01-15T10:00:00.000000Z"
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "token_type": "bearer"
}
```

### خطأ في الصلاحيات

```json
{
    "error": "Forbidden. Insufficient role."
}
```

### خطأ في التوكن

```json
{
    "error": "Unauthenticated or invalid token"
}
```

## نصائح مهمة

1. **تأكد من صحة الـ Token**: استخدم الـ token الصحيح من استجابة تسجيل الدخول
2. **تجنب المسافات الزائدة**: تأكد من عدم وجود مسافات زائدة في header Authorization
3. **استخدم Bearer**: تأكد من استخدام "Bearer " قبل الـ token
4. **تأكد من صحة JSON**: استخدم JSON صحيح في الطلبات

## استكشاف الأخطاء

### خطأ "Invalid character in header content"

-   تأكد من عدم وجود أحرف خاصة في header
-   تأكد من استخدام Bearer بشكل صحيح
-   تأكد من عدم وجود مسافات زائدة

### خطأ "Unauthenticated"

-   تأكد من صحة الـ token
-   تأكد من إرسال header Authorization
-   تأكد من أن الـ token لم ينته صلاحيته

### خطأ "Forbidden"

-   تأكد من أن المستخدم لديه الصلاحية المناسبة
-   تأكد من أن الدور صحيح في قاعدة البيانات

