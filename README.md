# QuizLive V2

ระบบทำข้อสอบ Interactive คล้าย Kahoot แบบพื้นฐาน

Stack: HTML + Bootstrap, PHP 8.3, Node.js + Socket.IO, MariaDB, Redis optional

โครงสร้างใหม่:
- Question Bank: เพิ่ม/แก้/ลบคำถาม
- Quiz Sets: สร้างชุดข้อสอบจากคลังคำถาม
- Live Rooms: เปิดห้องสอบสดจากชุดข้อสอบ ได้ PIN/QR ใหม่ทุกครั้ง
- History: ดูประวัติห้องสอบย้อนหลัง
- Realtime: ครูกดข้อถัดไป นักเรียนเปลี่ยนทันที / นักเรียนตอบ ครูเห็นคะแนนทันที

## ติดตั้ง

```bash
sudo apt update
sudo apt install -y nginx mariadb-server redis-server php8.3 php8.3-fpm php8.3-mysql php8.3-mbstring php8.3-curl php8.3-xml php8.3-zip git unzip
curl -fsSL https://deb.nodesource.com/setup_22.x | sudo -E bash -
sudo apt install -y nodejs
```

## DB ใหม่

```bash
sudo mysql
```

```sql
CREATE DATABASE quizlive_v2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'quizlive_user'@'localhost' IDENTIFIED BY 'CHANGE_THIS_PASSWORD';
GRANT ALL PRIVILEGES ON quizlive_v2.* TO 'quizlive_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

```bash
cd /var/www/html/quizlive_v2
mysql -u quizlive_user -p quizlive_v2 < sql/schema.sql
cp config/config.example.php config/config.php
nano config/config.php
```

## Node Socket.IO

```bash
cd /var/www/html/quizlive_v2/node
npm install
pm2 start server.js --name quizlive-v2-socket
pm2 save
```

## URL

- `/quizlive_v2/teacher/`
- `/quizlive_v2/teacher/questions.php`
- `/quizlive_v2/teacher/quizzes.php`
- `/quizlive_v2/teacher/rooms.php`
- `/quizlive_v2/teacher/history.php`
- `/quizlive_v2/student/join.php`

ดูตัวอย่าง Nginx ได้ที่ `nginx-subfolder.conf`
