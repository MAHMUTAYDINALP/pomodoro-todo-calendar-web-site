# 🍅 Akıllı Üretkenlik Platformu: Pomodoro, To-Do & Takvim

Bu proje; zaman yönetimi, görev takibi ve etkinlik planlamasını tek bir merkezde toplayan **"Hepsi Bir Arada" (All-in-One)** bir web uygulamasıdır. Kullanıcıların çalışma verimliliğini artırmak amacıyla tasarlanmış olup, güçlü bir arka plan (Backend) mimarisi ve güvenli veritabanı yönetimi ile desteklenmektedir.

> **🎓 Akademik Bilgi & Takım Çalışması:**
> Bu proje, **Mahmut Aydınalp** ve **Mustafa Karadag** tarafından, Karadeniz Teknik Üniversitesi (KTÜ) 2. Sınıf **İleri Web Programlama** dersi kapsamında tasarlanmış ve tam yığın (Full-Stack) olarak geliştirilmiştir.

---

## 🌟 Sistemin Öne Çıkan Özellikleri

Proje, 4 ana modülün birbirine entegre bir şekilde, kusursuzca çalışması üzerine inşa edilmiştir:

### 🔐 1. Güvenlik ve Kullanıcı Yönetimi (Auth System)
* **Kriptografik Güvenlik:** Kullanıcı şifreleri veritabanına düz metin (plain text) olarak değil, **Hashlenerek** (şifrelenerek) kaydedilir.
* **Oturum Yönetimi:** Çerezler (Cookies) ve Session kullanılarak aktif edilen **"Beni Hatırla"** özelliği sayesinde kullanıcılar sürekli giriş yapmak zorunda kalmaz.
* **Rol Bazlı Erişim:** Standart kullanıcı kayıt/giriş işlemlerinin yanı sıra, sistemi denetlemek için özel bir **Admin Girişi** ve paneli bulunmaktadır.

### ⏱️ 2. Gelişmiş Pomodoro Motoru (Smart Timer)
Sıradan bir geri sayım aracından çok daha fazlasıdır:
* **Otomatik Geçiş Algoritması:** Etüt süresi bittiğinde sistem bunu algılar ve otomatik olarak "Mola" süresini başlatır.Aynı zamanda mola ve etüt bittiginde sesli bir bildirim verir.
* **Oturum Sayacı:** Kullanıcının o gün kaç etüt (odaklanma seansı) tamamladığını arka planda sayar ve gösterir.
* **Gizli Ayar Paneli:** Kullanıcılar, arayüzdeki gizli bir menü üzerinden etüt ve mola sürelerini kendi çalışma stillerine göre özelleştirebilir.

### 📅 3. İnteraktif Takvim (Google Calendar Klonu)
* Kullanıcıların ileri tarihli etkinlikler, toplantılar veya sınavlar ekleyebileceği, gün bazlı çalışan dinamik bir takvim modülüdür. Veriler veritabanında tarih/saat damgalarıyla (Timestamp) tutulur.

### ✅ 4. Dinamik Görev ve Liste Yönetimi
* **To-Do Paneli:** Günlük görevlerin eklendiği, tamamlanan görevlerin "Tik (✅)" işaretiyle işaretlenip üstünün çizildiği interaktif görev yöneticisi.
* **Özel Listelerim:** Kullanıcıların "Alışveriş, İzlenecekler, Proje Fikirleri" gibi özel başlıklar altında alt listeler oluşturabildiği ve içindeki elemanları yönetebildiği kişiselleştirilmiş alan.

---

## 📸 Uygulama Görselleri

## ANA SAYFA

<img width="1918" height="961" alt="ana sayfa" src="https://github.com/user-attachments/assets/59a10c38-3db7-413d-96f0-5de6f70a3e02" />

---

## GİRİŞ EKRANI
 
<img width="1910" height="960" alt="giriş ekranı" src="https://github.com/user-attachments/assets/777c102b-4e19-4792-bb4c-92bdaf5d7a84" />

---

## TODO PANELİ GÖREV EKLEME VE TAMAMLAMA

<img width="1919" height="959" alt="todo paneli görev ekleme ve tamamlama" src="https://github.com/user-attachments/assets/86b9bd71-ff28-4b34-86b4-90f6f675f71d" />

---
## TAKVİM ETKİNLİK EKLEME

<img width="1916" height="960" alt="takvim etkinlik ekleme" src="https://github.com/user-attachments/assets/e89e0184-eb08-4065-acb5-8dcdd33ee640" />

---

##TAKVİM ETKİNLİK SİLME 

<img width="1907" height="999" alt="takvim etkinlik silme" src="https://github.com/user-attachments/assets/d21392cc-0e4e-4747-a1a2-2f50c42bfe28" />

---

## LİSTE OLUŞTURMA

<img width="1914" height="959" alt="liste oluşturma" src="https://github.com/user-attachments/assets/ae895835-0357-481d-a889-5698a9408724" />

---

## LİSTEYE ELEMAN EKLEME VE TAMAMLAMA

<img width="1908" height="959" alt="listeye eleman ekleme ve tamamlama" src="https://github.com/user-attachments/assets/ba36c387-11ca-48f0-8733-4c54698fb043" />

---

## ADMİN EKRANI

![admin ekranı](https://github.com/user-attachments/assets/543ec751-2f71-4475-a876-17b91297d05d)


---

## Geliştirenler:

Mahmut Aydınalp

https://github.com/MAHMUTAYDINALP

Mustafa Karadag

https://github.com/mustafa-karadag

