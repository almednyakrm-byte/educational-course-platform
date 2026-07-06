# منصة لتسجيل الدروس التعليمية
==========================

### Overview & Project Purpose
---------------------------

منصة لتسجيل الدروس التعليمية هي تطبيق ذكي يهدف إلى تسجيل وتتبع الدروس التعليمية، مما يسهل على المعلمين إدارة دروسهم وتتبع المشاركة من قبل الطلاب. يمكن للمعلمين إضافة وتحديث دروسهم، كما يمكنهم حذف دروس غير مُستخدمة. بالإضافة إلى ذلك، يمكن للمعلمين تتبع المشاركة من قبل الطلاب في كل درس.

### Project Structure Mapping
---------------------------

* `app/`: مجلد تطبيق Node.js
 + `controllers/`: مجلد يحتوي على كلاسات التحكم
 + `models/`: مجلد يحتوي على كلاسات البيانات
 + `routes/`: مجلد يحتوي على كلاسات الطرق
 + `services/`: مجلد يحتوي على كلاسات الخدمات
* `docker/`: مجلد يحتوي على ملفات docker-compose
* `database/`: مجلد يحتوي على ملفات قاعدة البيانات
* `tests/`: مجلد يحتوي على ملفات الاختبار

### Step-by-Step Instructions on Running the Environment
---------------------------------------------------

1. **تثبيت الحاجيات**:
bash
npm install

2. **تشغيل docker-compose**:
bash
docker-compose up

3. **تشغيل قاعدة البيانات**:
bash
docker-compose exec db psql -U postgres

4. **تشغيل تطبيق Node.js**:
bash
docker-compose exec app npm start

5. **تشغيل اختبار**:
bash
docker-compose exec app npm test


### Listing of Modules, Tables, and Roles
--------------------------------------

#### Modules:

* `drives`: يحتوي على كلاسات البيانات المتعلقة بالدروس
* `users`: يحتوي على كلاسات البيانات المتعلقة بالطلاب والمعلمين

#### Tables:

* `drives`: يحتوي على بيانات الدروس
* `users`: يحتوي على بيانات الطلاب والمعلمين
* `drive_participations`: يحتوي على بيانات المشاركة من قبل الطلاب في كل درس

#### Roles:

* `admin`: يحتوي على صلاحيات إدارة التطبيق
* `teacher`: يحتوي على صلاحيات إدارة دروس المعلمين
* `student`: يحتوي على صلاحيات المشاركة في الدروس

### Contact Developer Details
-----------------------------

* **اسم المطور**: محمد عبد الله
* **بريد الإلكتروني**: [mohamed.abdalla@example.com](mailto:mohamed.abdalla@example.com)
* **رقم الهاتف**: 0123456789

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
