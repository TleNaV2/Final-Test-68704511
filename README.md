# 🛍️ ระบบจัดการสินค้า MyShop

ระบบจัดการสินค้าออนไลน์ที่สร้างด้วย **Vue.js 3** และ **PHP API**

## 🎯 ฟีเจอร์หลัก

- ✅ **Dashboard หน้าแรก** - ส่วนอ้อนรับและนำทาง
- ✅ **เพิ่มสินค้า** - ฟอร์มอัปโหลดสินค้าใหม่
- ✅ **แสดงสินค้า** - ตารางแสดงรายการสินค้า
- ✅ **Product Cards** - การแสดงผลแบบ Card
- ✅ **CRUD Operations** - เพิ่ม อ่าน แก้ไข ลบข้อมูล
- ✅ **Responsive Design** - ใช้ได้กับทุกอุปกรณ์
- ✅ **Bootstrap 5** - มีดีไซน์สวยงาม

---

## 🚀 การเริ่มต้นใช้งาน

### วิธีที่ 1: ใช้ Script (แนะนำ)

**บน Windows:**
```bash
START.bat
```

**บน macOS/Linux:**
```bash
chmod +x START.sh
./START.sh
```

### วิธีที่ 2: รันคำสั่งด้วยมือ

```bash
npm install
npm run serve
```

จากนั้นเปิดเบราว์เซอร์ไปที่ `http://localhost:8080`

---

## 🗄️ การตั้งค่าฐานข้อมูล

เปิด phpMyAdmin และนำเข้าไฟล์ `php_api/db_product.sql`

---

## 📱 หน้าต่างๆ ของแอพ

| หน้า | เส้นทาง | วัตถุประสงค์ |
|------|---------|-----------|
| 🏠 หน้าแรก | `/` | แสดงเมนูหลัก |
| ➕ เพิ่มสินค้า | `/show_product` | เพิ่มสินค้าใหม่ |
| 📊 แสดงสินค้า | `/show_data` | ตารางสินค้า |
| 🎴 Product List | `/product_list` | Card View |

---

## 🔌 API Endpoints

```
POST   /php_api/product.php    เพิ่มสินค้า
GET    /php_api/product.php    ดึงทั้งหมด
DELETE /php_api/product.php    ลบสินค้า
```

---

## 📦 Dependencies

- Vue.js 3, Vue Router 4, Vuex 4, Bootstrap 5, PHP 8.1+, MySQL

---

## 🐛 การแก้ไขปัญหา

- **CORS Error**: ตั้งค่าไว้แล้วใน `php_api/product.php`
- **Database Error**: ตรวจสอบ XAMPP กำลังทำงาน
- **Port 8080 ถูกใช้**: `npm run serve -- --port 3000`

สำหรับข้อมูลเพิ่มเติม ดูไฟล์ `SETUP_GUIDE.md`
