# Tumtook All-in-One Modules

ปลั๊กอินนี้รวมปลั๊กอิน Tumtook ทั้งหมดที่แนบมาไว้ในปลั๊กอินเดียว โดยเก็บโค้ดเดิมไว้ใน `modules/` เพื่อให้ asset path, vendor, shortcode, Gutenberg block และ logic เดิมทำงานเหมือนเดิมมากที่สุด

## Modules Included

1. Tumtook Brand Showcase
2. Tumtook Download PDF Catalog
3. Tumtook Gallery
4. Tumtook Dynamic Comparison Table
5. Tumtook Page Article Recommendations
6. Tumtook Page Card Products ทั้งหมด
7. Tumtook Page Product Recommendations
8. Tumtook Job Working Cards
9. Tumtook Video How To Slider
10. Tumtook Home Product Recommendations
11. Tumtook Contact Map

## Shortcodes Included

- `[tumtook_contact_map]`
- `[tumtook_brand_showcase]`
- `[tumtook_brand_showCase]`
- `[tumtook_catalog code="PDF"]`
- `[gallery_pdf code="PDF" text="ดาวน์โหลด PDF"]`
- `[tumtook_gallery]`
- `[tumtook_gallery_auto]` (alias เดิมของ Tumtook Gallery)
- `[tumtook_comparison]`
- `[tumtook_recommended_articles]`
- `[tumtook_product_cards]`
- `[tumtook_recommended_products]`
- `[tumtook_home_recommended_products]`
- `[tumtook_job_working_cards]`
- `[video_how_to_slider]`
- `[tumtook_video_how_to_slider]`
- `[tumtook_video_how_to_youtube]`
- `[tumtook_video_how_to_recommended_products]`

## Installation

1. Deactivate the old standalone Tumtook plugins first.
2. Upload `tumtook-all-in-one.zip` in WordPress Admin > Plugins > Add New > Upload Plugin.
3. Activate **Tumtook All-in-One Modules**.
4. Keep existing shortcodes and page meta as-is. The plugin preserves the original meta keys and shortcode names.

## Tumtook Brand Showcase — ดีไซน์การ์ด

1. เปิดแก้ไขหน้าแบรนด์ที่มี URL ใต้ `/brand/` ใน WordPress
2. ในกล่อง **รูป Brand Showcase** เลือกหรืออัปโหลดรูปแนวตั้ง 4:5 หนึ่งรูป แล้วกดอัปเดตหน้า
3. วาง `[tumtook_brand_showcase layout="cards"]` ใน widget Shortcode ของ Elementor หากมี shortcode เดิมอยู่แล้ว ระบบจะใช้แหล่งข้อมูลใหม่โดยอัตโนมัติ

ระบบสุ่มแสดงสูงสุด 8 แบรนด์จากหน้าที่เผยแพร่และมีรูป โดยใช้ชื่อหน้าและลิงก์หน้าแบรนด์อัตโนมัติ ถ้ายังไม่มีแบรนด์ที่เข้าเงื่อนไข จะแสดงชุดรูปเดิมที่บันทึกไว้สำหรับหน้านั้น ใช้ `source="page"` คู่กับ `page_id` หากต้องการล็อกให้แสดงชุดเดิมโดยเฉพาะ

หาก WordPress ยังไม่มีหน้าที่ `/brand/` โมดูลจะแสดงหน้ารวมแบรนด์ที่ URL นี้โดยอัตโนมัติ หากมีหน้าอยู่แล้ว สามารถใช้ shortcode เดียวกันในหน้านั้นได้

ทุกครั้งที่เปิดหรือรีเฟรชหน้า เบราว์เซอร์จะขอชุดแบรนด์ใหม่จาก WordPress โดยไม่เก็บชุดเดิม หากติดต่อ WordPress ไม่สำเร็จ จะแสดงรูปชุดที่โหลดมากับหน้า

การ์ดที่มีลิงก์กดได้ทั้งรูป ชื่อ คำอธิบาย และพื้นที่ว่างของการ์ด เมื่อ hover เฉดดำกับข้อความจะเลื่อนขึ้นพร้อมกัน 10% ของความสูงการ์ด โดยข้อความยังเป็นสีขาว รองรับการกดด้วยคีย์บอร์ดและลดการเคลื่อนไหวตามการตั้งค่าเครื่อง การ์ดที่ไม่มีลิงก์แสดงเป็นข้อมูลธรรมดา

ดีไซน์การ์ดขยายแถบสไลด์เต็มความกว้างหน้าจอเหมือนดีไซน์ปกติ แม้วาง shortcode ใน container แบบ boxed ของ Elementor โดยหัวข้อและการ์ดแรกเริ่มตรงแนว container และปรับจำนวนการ์ดที่เห็นตามขนาดหน้าจอ เลื่อนดูรายการถัดไปได้ด้วยการลาก ปัด หรือกดลูกศร และสามารถวางสองดีไซน์ร่วมกันบนหน้าเดียวกันได้

ตรวจฝั่ง PHP ด้วย `php modules/tumtook-brand-showcase/tests/smoke.php` จากโฟลเดอร์ปลั๊กอิน โดยใช้ข้อมูลจำลองและไม่เชื่อมต่อฐานข้อมูล

## Tumtook Page Article Recommendations

วาง `[tumtook_recommended_articles]` ในเนื้อหา, บล็อก Shortcode หรือ widget Shortcode ของ Elementor บนหน้าอื่นได้ทันที โมดูลจะใช้การตั้งค่าในกล่อง **Card บทความ ทั้งหมด** ของหน้าที่แสดงอยู่ หากยังไม่เคยบันทึกจะใช้ค่าเริ่มต้น (หัวข้อ “บทความน่าสนใจ” และบทความสูงสุด 10 รายการ) ในหน้า archive หรือ template ที่ไม่มีหน้าปัจจุบันจะใช้ค่าเริ่มต้นเช่นกัน

```text
[tumtook_recommended_articles]
[tumtook_recommended_articles limit="6"]
[tumtook_recommended_articles page_id="123"]
[tumtook_recommended_articles post_id="123" limit="6"]
```

- `page_id`: ID ของหน้าต้นทางที่ต้องการใช้การตั้งค่า เช่น หัวข้อ ข้อความปุ่ม ลิงก์ดูทั้งหมด และจำนวนบทความ กล่องตั้งค่าจะแสดง shortcode พร้อม ID ของหน้านั้นให้คัดลอก
- `post_id`: ใช้แทน `page_id` ได้ และรองรับ shortcode เดิม หากระบุทั้งสองค่าจะใช้ `post_id` ที่มากกว่า 0 ก่อน
- `limit`: จำนวนบทความ 1–10 รายการสำหรับ shortcode นั้น ไม่แก้ค่าที่บันทึกไว้ หากไม่ระบุหรือใช้ `0` จะใช้จำนวนจากการตั้งค่า

หากปิด “เปิดใช้งาน section นี้” ในหน้าต้นทาง shortcode ที่อ้างอิงหน้านั้นจะไม่แสดงบนเว็บ วาง shortcode ซ้ำหลายตำแหน่งได้ โดยแต่ละ slider ทำงานแยกกัน ระบบยังสุ่มบทความที่เผยแพร่แล้วตามเดิม ทั้งตอนแสดงครั้งแรกและตอนโหลดรายการใหม่ผ่าน AJAX การอ้างอิงหน้าต้นทางเป็นการใช้การตั้งค่าร่วมกัน ไม่ได้ล็อกรายการบทความที่สุ่มได้

ตรวจการทำงานฝั่ง PHP ด้วย `php modules/tumtook-page-article-recommendations/tests/smoke.php` จากโฟลเดอร์ปลั๊กอิน ชุดทดสอบใช้ข้อมูลจำลองและไม่เชื่อมต่อฐานข้อมูล

## Tumtook Home Product Recommendations

โมดูล `modules/tumtook-home-product-recommendations/` ใช้รูปแบบการ์ดและ slider จาก Product Recommendations โดยเลือกหน้าที่ต้องการแสดงบน Home ได้เอง

1. เปิดหน้าแก้ไข Page ที่ใช้เป็น Home แล้วหากล่อง **Tumtook Home — เลือกหน้าที่แสดง**
2. เลือกหน้าจาก Select แล้วกด **+ เพิ่มหน้า** เพื่อเพิ่มรายการ ใช้ปุ่ม **↑ / ↓** จัดลำดับ และ **ลบ** เพื่อนำรายการออก
3. ตั้งหัวข้อ ข้อความปุ่ม ลิงก์ดูทั้งหมด และจำนวนการ์ดสูงสุด (`0` = ทุกหน้าที่เลือก)
4. วาง `[tumtook_home_recommended_products]` ในเนื้อหาหรือ widget Shortcode ของ Elementor แล้วบันทึกหน้า

เลือกได้เฉพาะ Page ที่เผยแพร่ ไม่มีรหัสผ่าน และไม่ใช่หน้าที่กำลังตั้งค่า การ์ดแสดงตามลำดับที่เลือก ไม่มีการสุ่มหรือเติมหน้าที่ไม่ได้เลือก หากไม่เลือกหน้า หรือปิดใช้งานส่วนนี้ จะไม่แสดงบนหน้าเว็บ

ข้อมูลการ์ดอ่านจาก `Card Category ทั้งหมด` ของหน้าต้นทาง (`_ttpr_page_*`) และรองรับข้อมูลเก่า (`_ttpc_page_*` สำหรับชื่อ รูป และราคา) หากไม่มีชื่อหรือรูปที่กำหนดไว้จะใช้ชื่อหน้าและ Featured Image แทน ถ้าไม่มีรูปเลยจะแสดงกรอบภาพสำรอง และถ้าไม่มีราคาจะซ่อนราคา

หากวาง shortcode ผ่าน template และต้องการระบุหน้าที่เก็บการตั้งค่า ใช้ `[tumtook_home_recommended_products page_id="123"]` โดยเปลี่ยน `123` เป็น ID ของหน้า Home โมดูลใช้ meta `_tt_home_product_recommendations` และ CSS/JS `tthpr-*` แยกจากโมดูลเดิม

ตรวจการทำงานฝั่ง PHP ด้วย `php modules/tumtook-home-product-recommendations/tests/smoke.php` จากโฟลเดอร์ปลั๊กอิน ชุดทดสอบใช้ข้อมูลจำลองและไม่เชื่อมต่อฐานข้อมูล

## Tumtook Gallery

สำหรับ Gallery อีกชุดที่ใส่แค่ code ใน shortcode ใช้โมดูลแยก [Tumtook Gallery Code](modules/tumtook-gallery-code/README.md): `[tumtook_gallery_code code="VN"]` และตั้ง API ครั้งเดียวใน Settings → Tumtook Gallery Code

โมดูล `modules/tumtook-gallery/` รวมความสามารถ Gallery Auto ไว้ใน Gallery เดียว สำหรับแสดงภาพแบบ Pinterest: คอลัมน์กว้างเท่ากัน และเติมภาพถัดไปในคอลัมน์ที่สั้นที่สุด ทุกหน้ารวมถึง Home แสดงเต็มภาพตามสัดส่วนจริง เช่น 4:5, 9:16 และ 1:1 พร้อมค่อย ๆ เผยภาพเมื่อเลื่อนมาถึง ระบบจัดตำแหน่งก่อนแสดงการ์ด และคำนวณใหม่เมื่อขนาดรูปหรือพื้นที่แสดงผลเปลี่ยน รวมถึง container ใน page builder

1. ในหน้าแก้ไข Page เปิดกล่อง **Tumtook Gallery** แล้วตั้ง API URL, ตำแหน่งรายการรูป, Item Code Filter, ตำแหน่ง URL รูป และ Alt เช่นเดียวกับ Gallery เดิม
2. ใช้ค่าจาก `_tumtook_gallery_settings` เป็นหลัก หากยังไม่มีจะอ่านค่าเดิมจาก `_tumtook_gallery_auto_settings` และบันทึกครั้งถัดไปลง Gallery ชุดเดียว
3. วาง `[tumtook_gallery]` ในเนื้อหา หรือ widget Shortcode ของ page builder

```text
[tumtook_gallery]
[tumtook_gallery gap="16" radius="16"]
[tumtook_gallery gap="12" limit="30"]
```

ทุก Gallery รวมถึง Home ใช้คอลัมน์แบบเดียวกัน: 6 คอลัมน์บนจอกว้าง, 3 เมื่อพื้นที่ไม่เกิน 1024px และ 2 เมื่อไม่เกิน 767px โดยลดเหลือ 1 เมื่อพื้นที่แคบมาก ไม่รองรับการกำหนด `columns` หรือ `min_width` ใน shortcode แล้ว ค่าเดิมที่เคยใส่ไว้จะถูกละเว้น
- `gap`: ระยะห่างแนวนอนและแนวตั้ง ค่าเริ่มต้น 16px รองรับ 0–64px
- `radius`: ความโค้งมุมภาพ ค่าเริ่มต้น 16px รองรับ 0–100px
- `limit`: จำนวนรูปสูงสุด ค่าเริ่มต้นและเพดาน 50 รูป ใช้การแบ่ง Item Code สูงสุด 3 โค้ดแบบเดียวกับ Gallery เดิม
- `endpoint`: ใช้แทน API URL ของหน้านี้เฉพาะ shortcode นั้น โดยปกติให้กำหนด API URL ในกล่องตั้งค่าเพื่อเก็บ URL ไว้ฝั่งเซิร์ฟเวอร์

รองรับ lazy loading โดยโหลดภาพล่วงหน้าอย่างน้อย 1,000px ก่อนเลื่อนถึง พร้อมดึงข้อมูลครั้งละ 24 รูป ภาพสองแถวแรกใน Gallery ที่อยู่บนหน้าจอเริ่มโหลดทันที และให้ความสำคัญกับแถวแรก ส่วนรูปที่อยู่ไกลยังรอโหลดเพื่อไม่แย่งแบนด์วิดท์ ทุกหน้าจองพื้นที่ตามขนาดจาก API และปรับเป็นสัดส่วนจริงพร้อมจัดตำแหน่งในเฟรมเดียวกันเมื่อรูปโหลดสำเร็จ เปิดรูปขยายเต็มภาพพร้อมปุ่มก่อนหน้า/ถัดไปและคีย์บอร์ด

ตัดรูปซ้ำทั้งก่อนแบ่งหน้าฝั่ง API และก่อนแสดงการ์ด โดยเทียบแหล่งรูปเดียวกัน รวม URL ที่ต่างเฉพาะขนาด thumbnail ของ WordPress, พารามิเตอร์ปรับขนาด, แคช หรือ signature และยังแยกรูปที่มี `id`/`file`/`path` ต่างกัน การตรวจนี้อาศัย URL ของไฟล์ ไม่ใช่การเปรียบเทียบภาพที่อัปโหลดเป็นคนละไฟล์

เหลือกล่องตั้งค่า Tumtook Gallery เพียงกล่องเดียว โดย `[tumtook_gallery_auto]` เดิมเป็น alias ที่ใช้ค่าตั้งค่าและ assets ชุดเดียวกัน

เมื่อโหลดรูปครบแล้ว จะแสดง fade ปิดท้ายแบบ Gallery เดิมผ่าน `ttg-end-panel` และใช้ fade สีขาวบนมือถือ ตั้งสีพื้นหลังท้าย Gallery ได้ในกล่อง **Tumtook Gallery** (ค่าเริ่มต้น `#f9f9f9`)

ตรวจการทำงานฝั่ง PHP ด้วย `php modules/tumtook-gallery/tests/smoke.php` จากโฟลเดอร์ปลั๊กอิน ชุดทดสอบใช้ข้อมูลจำลองและไม่เชื่อมต่อฐานข้อมูลหรือ API จริง

## Tumtook Job Working Cards

ใช้ shortcode `[tumtook_job_working_cards]` สำหรับดึง post type งานจาก JetEngine มาแสดงเป็น card slider โดย frontend class และ slider namespace จะใช้ `ttwc-*` ทั้งหมด

ส่วน `ttwc-price` ดึงค่าจากฟิลด์ JetEngine ที่มี Name/ID เป็น `salary` ของแต่ละโพสต์โดยอัตโนมัติ เช่น `18,000–25,000 บาท` หรือ `ตามตกลง` ทั้งการแสดงครั้งแรกและการโหลดใหม่ผ่าน AJAX ถ้าไม่มีค่าจะเว้นว่าง โดยไม่ดึงสถานที่ บริษัท หรือข้อความย่อมาแทน

ชื่อใน `ttwc-product-title` และเงินเดือนใน `ttwc-price` แสดงเต็มและขึ้นบรรทัดใหม่ได้โดยไม่จำกัด 2 บรรทัด การ์ดทุกใบในสไลด์ชุดเดียวกันยืดสูงเท่ากับใบที่มีเนื้อหาสูงที่สุด และวางเงินเดือนชิดด้านล่างในระดับเดียวกัน ทั้งเดสก์ท็อปและมือถือ

### วิธีใช้ Shortcode

- แสดง Job Working posts ทั้งหมด: `[tumtook_job_working_cards]`
- ระบุ post type เอง: `[tumtook_job_working_cards post_type="job-working"]`
- เลือก category ด้วย slug หรือชื่อ category: `[tumtook_job_working_cards taxonomy="job-category" category="design"]`
- เลือกหลาย category: `[tumtook_job_working_cards taxonomy="job-category" category="design,marketing"]`
- เลือก category ด้วย term id: `[tumtook_job_working_cards taxonomy="job-category" category_id="12"]`
- จำกัดจำนวนเองเฉพาะกรณีที่ต้องการ: `[tumtook_job_working_cards limit="8"]`

### คำอธิบาย Attribute

- `post_type`: slug ของ post type งาน ถ้าไม่ใส่ ระบบจะลองหา `job-working`, `job_working`, `jobworking`, `jobs`, `job` ให้อัตโนมัติ
- `taxonomy`: slug ของ taxonomy ที่ใช้กรอง category เช่น `job-category`
- `category`: slug, ชื่อ category, หรือ id ของ term ใช้คั่นหลายค่าด้วย comma หรือขึ้นบรรทัดใหม่ได้
- `category_id`: id ของ term โดยตรง ใช้คั่นหลายค่าด้วย comma ได้
- `limit`: จำนวน card ที่ต้องการแสดง ถ้าไม่ใส่หรือปล่อยว่าง จะแสดงรายการที่ match ทั้งหมด
- `title`: หัวข้อ section ค่าเริ่มต้นคือ `งานที่น่าสนใจ`
- `view_all_label`: ข้อความลิงก์ดูทั้งหมด ค่าเริ่มต้นคือ `ดูงานทั้งหมด`
- `view_all_url`: URL ของลิงก์ดูทั้งหมด
- `button_label`: ข้อความปุ่มในการ์ด ค่าเริ่มต้นคือ `ดูรายละเอียด`
- `info_meta`: meta key ที่ใช้แสดงใน `ttwc-price` ค่าเริ่มต้นคือ `salary` หากต้องการใช้ฟิลด์อื่นให้ระบุเอง เช่น `info_meta="salary_range"` โดยฟิลด์ที่ไม่มีค่าจะแสดงว่าง
- `badge_meta`: meta key สำหรับ badge ถ้าไม่ใส่จะใช้ term แรกจาก taxonomy
- `image_meta`: meta key รูปภาพ ถ้าไม่ใส่จะใช้ featured image ก่อน
- `orderby`: วิธีเรียงข้อมูล รองรับ `rand`, `date`, `title`, `menu_order`
- `include`: post id ที่ต้องการแสดงเท่านั้น คั่นด้วย comma ได้
- `exclude`: post id ที่ไม่ต้องการแสดง คั่นด้วย comma ได้

ถ้าไม่ใส่ `category` และ `category_id` ระบบจะแสดงทุก category และถ้าไม่ใส่ `limit` จะไม่มีการจำกัดจำนวน card.

## Important

Do not activate this combined plugin together with the old standalone versions. If both are active, PHP class/function conflicts may occur. The loader includes basic guard checks and admin notices, but the cleanest setup is to use only this combined plugin.

## Version 1.0.1

- Fixed Tumtook catalog image rendering by adding a same-origin WordPress image proxy fallback.
- Catalog images now use server-side cached image URLs first and fall back to the original remote image URL if needed.
- Added support for multiple possible API image URL fields such as `fileUrl`, `imageUrl`, `url`, and `path`.

## Contact Map — v1.0.99

เพิ่มโมดูล `modules/tumtook-contact-map/` สำหรับแผนที่ Mapbox พร้อมโมเดล GLB อุดมสุข สุขสวัสดิ์ และพระประแดง

### ตั้งค่าและวางใน Elementor

1. อัปเดตปลั๊กอิน **Tumtook All-in-One Modules** ด้วยไฟล์ ZIP เวอร์ชัน 1.0.99 ถ้าเคยใช้ Tumtook Contact Map ตัวแยก ให้ปิดตัวแยกก่อน
2. ไป **Settings → Tumtook Contact Map** ใส่ Mapbox Public token ที่ขึ้นต้น `pk.` แล้วกด **บันทึกการตั้งค่า**
3. เปิดหน้า Contact ใน Elementor ค้นหาวิดเจ็ต **Tumtook Contact Map** แล้วลากลง Container หรือใช้ Shortcode widget ใส่ `[tumtook_contact_map]`
4. อัปเดตหน้าแล้วตรวจหน้าจริง ใน Elementor editor ต้องกดเปิดแผนที่เองเพื่อหลีกเลี่ยงการโหลดแผนที่ซ้ำระหว่างแก้หน้า

ไม่ต้องติดตั้งปลั๊กอินแผนที่ตัวแยก และไม่ต้องกรอก token บนหน้าเว็บ โมดูลไม่ได้ฝัง token ของบัญชีใดไว้ในแพ็กเกจ หากมีค่า `ttcm_token` จากตัวแยกเดิม จะอ่านเป็นค่าเริ่มต้นได้

### สิ่งที่รวมอยู่

- ภาพรวม 3 สาขาเมื่อเปิดหน้า หมุดจัดอยู่บริเวณกลางแผนที่ คลิกหมุดหรือการ์ดสาขาเพื่อซูมเข้า
- สีพื้นขาวอมเทา แม่น้ำฟ้าอ่อน หมุดแดง และปุ่ม Google Maps สีแดง
- โมเดลครบ 3 สาขา พร้อมตำแหน่งและมุมกล้องที่จัดไว้ในพรีวิว
- พื้นที่ clip เฉพาะใต้โมเดลเพื่อตัดอาคารเดิมที่ซ้อนกัน อาคารรอบข้างยังคงเป็น 3D
- ตั้งค่า Longitude, Latitude และองศาโมเดลแยกแต่ละสาขาได้ในหลังบ้าน เว้นว่างเพื่อคืนค่าเริ่มต้น
- โหลด asset แผนที่เฉพาะหน้าที่ใช้ shortcode หรือวิดเจ็ต รองรับวิดเจ็ตที่ Elementor เพิ่มหรือแทนที่ภายหลัง
- เมื่อ WebGL หรือ Mapbox ใช้งานไม่ได้ ยังเลือกสาขาและกด Google Maps ได้

Public token อยู่ในหน้าเว็บตามการทำงานปกติของ Mapbox ควรกำหนด Allowed URLs ให้ตรงโดเมนเว็บไซต์ ไม่ใช้ Secret token (`sk.`) ตำแหน่งโมเดลยังเป็นการจัดวางจากภาพโดยประมาณ ส่วนลิงก์นำทางเก็บจุด Google Maps ที่ให้มา

โมดูลนี้ไม่แก้ header/footer ไม่เปลี่ยนหน้า Contact ให้อัตโนมัติ และไม่ลบการตั้งค่าเมื่อปิดปลั๊กอิน

### Contact Map: ตรวจ Token และข้อความสำรอง — v1.0.100

ก่อนสร้างแผนที่ โมดูลตรวจ Public token และขอข้อมูล Mapbox Standard เพื่อยืนยันว่าบริการตอบกลับได้ หากไม่มี token รูปแบบผิด ถูกปฏิเสธ (401/403) คำตอบว่าง/ผิดรูปแบบ หรือเครือข่ายล้มเหลว จะแสดงข้อความแทนแผนที่ พร้อมปุ่มลองใหม่ โดยยังเลือกสาขาและเปิด Google Maps ได้

การตรวจการเชื่อมต่อมีเวลารอสูงสุด 10 วินาที และการโหลดแผนที่มีเวลารอสูงสุด 20 วินาที หากแผนที่รายงานข้อผิดพลาดภายหลัง จะนำแผนที่ออกและแสดงข้อความสำรองเช่นกัน การถอดวิดเจ็ต Elementor จะยกเลิกคำขอและตัวจับเวลาที่ค้างอยู่

ตรวจด้วยการจำลอง 55 เงื่อนไข รวมถึง retry, การถอดวิดเจ็ตระหว่างรอ และคำตอบที่ว่าง พร้อมทดสอบ token ใช้งานจริงบนพรีวิว

### Contact Map typography — v1.0.104
Module text and HTML controls inherit the surrounding theme/Elementor font family, without loading a separate web font. Mapbox canvas place labels continue to use the basemap glyph font. Wrapper margin and max-width are left to the Elementor container.

### Contact Map theme compatibility — v1.0.105
Use a div for the module heading instead of header: the live site's global header selector sets sticky position and z-index 9999. Marker buttons now explicitly use flex centering, zero padding, and fixed border-box dimensions to prevent Hello Elementor button defaults from displacing their numbers. Theme font inheritance is preserved.


## 1.0.107 — Catalog API resilience

- Share upstream API responses across pages, item filters and display limits; serialize refreshes with an expiring database lock.
- Increase API timeout from 5 to 15 seconds and allow up to five redirects.
- Keep last successful catalog images for up to seven days as an outage fallback; retry failures after a 30-second cooldown. Admin preview still reports failures.
- Public read-only load-more requests no longer require a nonce embedded in cached HTML. Page publication and private-page capability checks remain enforced; admin preview and saving retain nonce checks.
- Initialize gallery controls after the DOM is ready, including delayed script execution.
- Mark server-rendered catalog errors as non-cacheable, so compatible page-cache plugins do not persist transient failures.

After installing, purge FlyingPress page cache and any CDN HTML cache once. Existing cached error pages must be removed. If JavaScript delay is enabled and the gallery controls only respond after interaction, exclude `api-catalog-images-viewer/assets/js/frontend.js` from delay and test again. No FlyingPress-specific hook is required by this release.

Validation: standalone simulated API/cache regression tests (10 checks), PHP syntax validation and JavaScript syntax validation. Live server-to-API connectivity and FlyingPress behavior must be verified on the deployment server; this workspace has no FlyingPress installation.


## 1.0.108 — Show the full catalog

Catalog renders every item immediately. Removed the load-more button, frontend AJAX requests, and load-more endpoint. Existing `limit` and `per_page` shortcode attributes no longer truncate the catalog. Images retain lazy loading; product detail accordions remain available. Purge page/CDN caches after deployment.


## 1.0.110 — Roll back slider recovery after a performance report

Restores product image handling and article initialization from 1.0.108, removing the automatic image retries, eager original-image fallback and added article Elementor hooks introduced in 1.0.109. Keeps the catalog API resilience and full-catalog rendering changes. Module asset versions are bumped to invalidate the 1.0.109 JavaScript URLs.

Purge FlyingPress and CDN HTML caches after deployment, then compare a first visit and a cached visit. This rollback mitigates the reported regression; it does not establish the cause of slow server responses.


## 1.0.111 — Production resilience and request limits

- Gallery stops after a failed fetch, exposes a manual retry button, and aborts stalled requests after 10 seconds. Its page size stays fixed across viewport changes. Gallery data starts loading within 600px of the viewport.
- Gallery, Article Recommendations, Product Recommendations, Product Cards and Job Cards initialize whether DOMContentLoaded is pending or already complete. Dynamic recommendation sections refresh only near the viewport, once per instance, with an 8-second timeout and the existing server-rendered fallback. Gallery Auto requests also have a 10-second timeout.
- API Catalog, Gallery and Gallery Auto use a shared JSON HTTP cache with an expiring database lock. Expired responses with a retained last-good copy are served immediately; a deduplicated WordPress cron event refreshes them in the background. A failed refresh has a 30-second cooldown and preserves usable data. Cold requests still need the upstream API and use a 5-second timeout and up to two redirects. Failed cold fetches also queue one background recovery attempt with a 15-second timeout; that longer wait happens outside the page response. Safe HTTP validation remains enabled for Gallery Auto.
- Processed API/Gallery snapshots survive module-version changes under keys scoped to their endpoint, paths, filters and settings. Last-good snapshots are retained for seven days after storage. Existing standalone module behavior remains available when the shared All-in-One cache class is absent.
- Recommendation refreshes reuse short backend caches instead of bypassing them. Product recommendation queries are cached for one minute. Job Cards now default to 12 entries and enforce a maximum of 50, including explicit include lists; use `limit` to choose a smaller supported count. Recommendation selections can remain the same for up to a minute.
- A small shared image-recovery script is loaded as a dependency only on pages using the affected modules. Broken card/catalog/gallery images get a manual retry control, and a successful load clears the missing-image state. It does not automatically retry images, force eager loading, preload originals, or bypass the browser cache. Responsive variants are removed only when the user explicitly retries the original image.

### Deployment and validation

Pull the complete release, including the new `includes/` and `assets/js/image-recovery.js` files. Purge FlyingPress page cache and CDN HTML cache after deployment so markup, module scripts and dependencies update together. Background API refresh requires working WordPress cron (or the site's existing server cron when DISABLE_WP_CRON is enabled). Cold-cache/API-outage pages cannot be made instantaneous without an existing snapshot.

Validate a first visit, scroll through Gallery and recommendations, test the retry controls on a deliberately failed request in a test environment, and compare page-cache headers. This release does not change FlyingPress/Cloudflare settings or explain why the production homepage returned no-store/MISS/BYPASS during the audit.

Regression checks: `node tests/frontend-resilience.js`, `node tests/image-recovery.js`, `php tests/api-cache.php`, `php tests/gallery-cache-integration.php`, `php tests/server-query-bounds.php`, existing module smoke suites, plus PHP and JavaScript syntax checks. Tests use simulated APIs and WordPress doubles; production speed and optimizer behavior must still be verified after deployment.


## 1.0.112 — Remove public retry controls

Removes the Gallery, Gallery Auto and individual-image retry buttons from the public website. No retry controls are generated on initial load or on error. Failed Gallery requests still stop without an automatic retry loop; timeouts, stale API fallback, viewport loading and backend caches remain in place. The image-recovery dependency is no longer enqueued. Its old URL remains as a compatibility asset for cached HTML and only restores a successfully loaded image; it creates no controls and sends no requests.

Purge FlyingPress and CDN HTML/optimized asset caches after pulling this version so older cached JavaScript cannot continue inserting the removed controls.

## 1.0.113

รวม Gallery Auto เข้า Tumtook Gallery และถอดโมดูล/กล่องตั้งค่า Auto แยกออก คง shortcode และ REST URL เดิมไว้เพื่อรองรับหน้าที่ใช้อยู่ หลังอัปเดตให้ล้าง page cache ของ FlyingPress/CDN เพื่อรับ HTML และ CSS/JS ชุดใหม่

## FAQ schema (1.0.114)

`[tumtook_faq]` emits one FAQPage JSON-LD block in the WordPress footer using only complete question/answer pairs actually rendered by this module. Repeated shortcode instances deduplicate identical pairs. Disabled, empty and editor/example FAQ content do not emit schema. No external requests are made. If another SEO integration owns FAQ markup, disable this module's output with `add_filter('tumtook_faq_schema_enabled', '__return_false');`. This does not automatically detect third-party schema.

Google retired FAQ rich results on May 7, 2026; this markup describes the content and does not guarantee a search feature or ranking improvement. After deployment purge page caches so the HTML includes the new JSON-LD. Test locally with `php modules/tumtook-page-faq/tests/smoke.php`.
