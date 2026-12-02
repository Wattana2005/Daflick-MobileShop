# Daflick-MobileShop (ระบบขายหน้าร้านมือถือ - POS Mobile Shop)

เว็บแอปพลิเคชันระบบขายหน้าร้าน (Point of Sale) สำหรับร้านจำหน่ายโทรศัพท์มือถือและอุปกรณ์เสริม พัฒนาด้วย **Laravel** และ **Tailwind CSS** มาพร้อมระบบจัดการสต็อกสินค้า ระบบสมาชิกสะสมแต้ม การคำนวณภาษีมูลค่าเพิ่ม (VAT) และการออกรายงานการขายครบวงจร

---

## ฟีเจอร์หลักของระบบ (Features)

- **หน้าขายหน้าร้าน (POS & Sales):** สร้างรายการขาย คำนวณส่วนลด ภาษีมูลค่าเพิ่ม (VAT) และจัดการรายการสินค้าในบิล (`SaleController`)
- **จัดการข้อมูลสินค้า (Product Management):** เพิ่ม ลบ แก้ไขข้อมูลสินค้า พร้อมระบบอัปโหลดรูปภาพสินค้า (`ProductController`)
- **ระบบลูกค้าและแต้มสะสม (Customer & Loyalty Points):** จัดเก็บฐานข้อมูลลูกค้าและระบบสะสมแต้มจากการซื้อสินค้า (`CustomerController`)
- **แดชบอร์ดภาพรวม (Dashboard):** แสดงสรุปข้อมูลสำคัญและยอดขายภาพรวมของร้าน (`DashboardController`)
- **ระบบรายงานและส่งออกไฟล์ (Reports & Export):** ดูรายงานสรุปยอดขาย ส่งออกรายงานเป็นไฟล์ **Excel** (`SalesReportExport`) และพิมพ์ใบเสร็จ/เอกสาร **PDF** (`dompdf`) (`ReportController`)
- **ระบบยืนยันตัวตนและจัดการบัญชี (Authentication & Profile):** ระบบล็อกอิน สมัครสมาชิก รีเซ็ตรหัสผ่าน และแก้ไขข้อมูลโปรไฟล์ผู้ใช้งาน (`Auth` & `ProfileController`)[cite: 1]

---

## เทคโนโลยีที่ใช้ (Tech Stack)

- **Backend:** PHP / Laravel Framework[cite: 1]
- **Frontend:** Blade Templates, Tailwind CSS, Alpine.js, Vite[cite: 1]
- **Database:** SQLite / MySQL (รองรับการรัน Migration)[cite: 1]
- **Libraries & Packages:**
  - `Laravel Excel` (สำหรับส่งออกรายงานการขาย)[cite: 1]
  - `DomPDF` (สำหรับสร้างเอกสาร PDF / ใบเสร็จ)[cite: 1]

---

## วิธีการติดตั้งและใช้งาน (Installation)

1. **โคลนโปรเจกต์ (Clone Repository):**
   ```bash
   git clone [https://github.com/Wattana2005/Daflick-MobileShop.git](https://github.com/Wattana2005/Daflick-MobileShop.git)
   cd Daflick-MobileShop
