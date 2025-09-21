-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 21 Eyl 2025, 12:03:34
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `tanitim_sitesi`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `cuisine`
--

CREATE TABLE `cuisine` (
  `id` int(20) NOT NULL,
  `yemek_adi` varchar(50) NOT NULL,
  `yemek_resmi` varchar(800) NOT NULL,
  `yemek_aciklama` varchar(800) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `cuisine`
--

INSERT INTO `cuisine` (`id`, `yemek_adi`, `yemek_resmi`, `yemek_aciklama`) VALUES
(1, 'Etli Ekmek', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRXjfDgDC4T1feyWoznSJmu8neUDoRUboW5Lw&s', 'Etli ekmek is a traditional dish from Konya, Turkey. It consists of a thin, crispy flatbread topped with finely minced meat (usually lamb or beef), onions, tomatoes, and spices, then baked in a wood-fired oven. It\'s often called \"Turkish pizza\" because of its appearance, but it has a unique taste and preparation style.'),
(2, 'Tirit', 'https://www.refikaninmutfagi.com/tirit-tarifi-tavuk-yemekleri-tirit-tarifi-2-1610-16-B.jpg', 'Tirit is a traditional dish from Konya, made by layering pieces of stale or toasted bread, then topping them with a rich mixture of shredded boiled meat (often lamb or chicken), meat broth, and sometimes yogurt or tomato sauce. It’s usually garnished with butter and spices, creating a hearty and flavorful meal.'),
(3, 'Bamya Çorbası', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRXGwJicBUCIP2nFdBe4x18GCj1Ip1z_S-XAA&s', 'Bamya çorbası (Okra soup) is a traditional Konya dish often served at weddings and special occasions. It is a tangy and flavorful soup made with dried baby okra, lamb or beef, tomato paste, lemon juice, and regional spices. The soup has a slightly sour taste and is typically served as a starter, especially in winter.'),
(4, 'Mevlana Böreği', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ9R4IyA9_W1Kn1Vsv6fSowJnuVMEku_IJ-AQ&s', 'Mevlana böreği is a savory pastry from Konya, named after the famous poet and mystic Rumi (Mevlana). It’s made with layers of thin dough filled with a mixture of ground meat, cheese, parsley, and spices. The börek is baked until golden and crispy, offering a rich, flavorful experience that reflects the culinary heritage of Konya.'),
(5, 'Konya Mantısı', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSBay-r9qjhzSNGVGTFqT4nS3XO-3fM7FkSaQ&s', 'Konya mantısı is a traditional Turkish dumpling dish from Konya, distinct for its unique shape and preparation. It consists of small, thin dough pockets filled with ground meat (usually lamb or beef), onions, and spices. After being boiled, the dumplings are typically served with a generous amount of garlic yogurt and melted butter, often garnished with paprika or dried mint. It\'s a beloved comfort food in Konya, showcasing the region\'s rich culinary traditions.'),
(6, 'Höşmerim', 'https://image.hurimg.com/i/hurriyet/75/750x422/6399dc5b4e3fe029c8a50681.jpg', 'Höşmerim is a traditional Turkish dessert, particularly popular in Konya. It’s made from a combination of semolina, sugar, butter, and milk, cooked together to form a thick, sweet, and creamy mixture. The dessert is often flavored with vanilla or a hint of lemon, then topped with crushed pistachios or other nuts. It\'s a rich and comforting treat, often served warm, and is known for its unique, slightly chewy texture.'),
(7, 'Arabaşı Çorbası', 'https://image.hurimg.com/i/hurriyet/75/750x422/5b115689e7aa3c0a04d67360.jpg', 'Arabaşı çorbası is a traditional soup from Konya, typically enjoyed in the colder months. It is made with a rich chicken or beef broth, spiced with various seasonings. The unique feature of this dish is the \"arabaşı\" dough, which is prepared separately and added to the soup. The dough is made from flour, water, and salt, boiled, and cut into small pieces or strips. This creates a thick, comforting texture, with the dough soaking up the flavorful broth. Often served with a side of garlic yogurt, arabaşı çorbası is a hearty and satisfying dish.'),
(8, 'Çebiç', 'https://i.lezzet.com.tr/images-xxlarge-recipe/cebic-88093e7c-735c-4c33-8d76-2712bc8708b1.jpg', 'Çebiç is a traditional dish from Konya, made with chicken that is cooked slowly in a flavorful broth, often with spices like saffron, turmeric, and garlic. The chicken is typically served with rice pilaf, and the dish is known for its delicate flavors and tender meat. It\'s a comforting and aromatic meal, often prepared for special occasions or family gatherings. The combination of the perfectly cooked chicken and fragrant rice makes çebiç a beloved dish in Konya\'s culinary tradition.'),
(9, 'Batırık', 'https://www.yenikonya.com.tr/uploads/2023/12/16/a4a12a6a_big.jpg', 'Batırık is a traditional dish from Konya, made with crushed wheat (or bulgur), yogurt, and various herbs and spices. It’s typically served as a hearty, savory dish, often enjoyed during the winter months. The wheat or bulgur is mixed with yogurt, sometimes flavored with garlic, and combined with spices such as paprika and cumin. It has a thick, comforting consistency and is often topped with melted butter or olive oil for extra richness. Batırık is a simple yet flavorful dish that showcases the rustic culinary traditions of Konya.\r\n\r\n'),
(10, 'Zerde', 'Mekanlar/cuisine/indir.jpg', 'It is an indispensable dessert at Konya weddings. Its preparation is as follows; it is prepared by cooking rice with water, adding barberry sugar and cloves. It is known as a kind of sweet rice porridge, which is colored and scented with saffron.'),
(12, 'zerde', ' Mekanlar/cuisine/yemek.jpg', 'shghgdgdgfd');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kategoriler`
--

CREATE TABLE `kategoriler` (
  `id` int(11) NOT NULL,
  `kategori_adi` varchar(255) NOT NULL,
  `kategori_aciklama` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kullanicilar`
--

CREATE TABLE `kullanicilar` (
  `kullanici_id` int(11) NOT NULL,
  `kullanici_adi` varchar(50) NOT NULL,
  `e_posta` varchar(100) NOT NULL,
  `sifre` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `kullanicilar`
--

INSERT INTO `kullanicilar` (`kullanici_id`, `kullanici_adi`, `e_posta`, `sifre`) VALUES
(1, 'samet', 'sametmc7@gmail.com', '$2y$10$EFx8EgYZ8.Hw1cVTYIoF2uKkxVZHgyHMU6qrlnRrLKuOnJjNBkP2W'),
(3, 'samet12', 'sametmc12@gmail.com', '$2y$10$PN/3RSQBJZsLB4g5VtUytOiG.WX.1L5mHFEUuve6sortL0DnCxZHu'),
(4, 'jax', 'sametmc15@gmail.com', 'samet1907');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `mekanlar`
--

CREATE TABLE `mekanlar` (
  `mekan_id` int(11) NOT NULL,
  `mekan_adi` varchar(100) NOT NULL,
  `mekan_konum` varchar(800) NOT NULL,
  `mekan_resim` varchar(800) NOT NULL,
  `mekan_aciklama` text DEFAULT NULL,
  `kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `mekanlar`
--

INSERT INTO `mekanlar` (`mekan_id`, `mekan_adi`, `mekan_konum`, `mekan_resim`, `mekan_aciklama`, `kategori`) VALUES
(1, 'Konya Kulesite AVM', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3148.7649111831706!2d32.4911276759541!3d37.88918017195674!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d085763e7fc745%3A0xa8cc75059757c591!2sKonya%20Kulesite%20AVM!5e0!3m2!1str!2str!4v1746637677474!5m2!1str!2str', 'https://images.endeksa.com/images/shopping-centers/photos/kule-site-avm.jpg', 'A lively multi-storey shopping centre with a food court, children\'s play area and supermarket.', 'shopping_malls'),
(2, 'Atatürk Museum', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.5763097196186!2d32.4878018!3d37.870203!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d085a95e47be3d%3A0x213f904f7b9a62ef!2zQXRhdMO8cmsgTcO8emVzaQ!5e0!3m2!1str!2str!4v1746648518900!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSE9JWH95kmGeOrYQQGLaumzH5hfTXK3KhX8A&s', 'Atatürk Museum in Konya is a historical building where Mustafa Kemal Atatürk stayed during his visits to the city. Today, it serves as a museum showcasing personal belongings, photographs, and documents related to Atatürk’s life and his time in Konya. The museum offers visitors a glimpse into Turkey’s early republican era and honors the memory of its founder in a respectful, informative setting.', 'museums'),
(3, 'Beyşehir Gölü', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d403680.6372001207!2d31.158594388462014!3d37.77234303484361!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14c54f3a7d53feb7%3A0x4a3d6596ad8ea733!2zQmV5xZ9laGlyIEfDtmzDvA!5e0!3m2!1str!2str!4v1746649195249!5m2!1str!2str', 'https://cdn.gokonya.com/other/beysehir-golu-milli-parki-3.jpg', 'Lake Seyşehir is the third largest lake and the largest freshwater lake in Türkiye, located in the Lakes Region, within the borders of Konya and Isparta provinces. It is located in a tectonic depression surrounded by the Taurus Mountains to the west and south, the volcanic Erenler Mountain to the east, and the Sultan Mountains and Anamas Mountains in the northwest-southeast direction.', 'lakes'),
(4, 'Şifa Sultan', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.6921688958814!2d32.494538999999996!3d37.8674926!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08500d4be3bdf%3A0x4608dc29a744f2dc!2s%C5%9Eifa%20Sultan!5e0!3m2!1str!2str!4v1746972293586!5m2!1str!2str', 'https://hamamlar.com/wp-content/uploads/2013/10/%C5%9Fifa-sultan-hamam%C4%B1.png', NULL, 'baths'),
(5, 'Meram Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.944163055883!2d32.444964299999995!3d37.8615969!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d0843054ec4c8d%3A0xc1c882ae3f52c38c!2sMeram%20Devlet%20Hastanesi!5e0!3m2!1str!2str!4v1746651989639!5m2!1str!2str', 'https://lh3.googleusercontent.com/places/ANXAkqEzuD40V_DG33y9pvYxkCrNIIxBUBueQ6O6fnmksiAXCjKOxCDzqsFnBjN0Ks07B72lVrvfIPqIRMNp0dm5yCCFQbPNtuU8F60=s4800-w1600', NULL, 'hospitals'),
(6, 'Aziz Pavlus Kilisesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.5465316101145!2d32.4931141!3d37.8708996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d085079e68107f%3A0x82096f7a20902688!2sAziz%20Pavlus%20Kilisesi!5e0!3m2!1str!2str!4v1746652426202!5m2!1str!2str', 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/27/Konya_Sen_Pol_Kilisesi_4486.jpg/500px-Konya_Sen_Pol_Kilisesi_4486.jpg', '\r\nThe Church of Saint Paul or Saint Pavlos is a historical Roman Catholic church located in the Meram district of Konya. The reason why the church bears the name of Paul is that he came to Iconium (Konya) during his first missionary trip to Anatolia.', 'churches'),
(7, 'Konya Kentplaza AVM', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3148.0575588585084!2d32.4948214!3d37.9057173!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08f810abfab47%3A0xc3aed0bcd635b32c!2sKonya%20Kentplaza%20AVM!5e0!3m2!1str!2str!4v1746695828619!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ0oOc_SOdZZvvoBjx6T469Rjwioh7HoRIdXw&s', 'Elegant multi-level shopping centre with over 120 shops, restaurants and a modern cinema.', 'shopping_malls'),
(8, 'Novaland Outket AVM', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3146.212570762248!2d32.524867799999996!3d37.948822299999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08e3d593d7717%3A0x7cff0f70bd4ad29a!2sNovaland%20Outlet%20Al%C4%B1%C5%9Fveri%C5%9F%20Merkezi!5e0!3m2!1str!2str!4v1746696021174!5m2!1str!2str', 'https://pbs.twimg.com/media/EHKSoYrW4AE5wDl.jpg', 'Modern shopping centre with famous brand stores, food court, cafes, cinema and supermarket.', 'shopping_malls'),
(9, 'M1 Konya AVM', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3146.1213859106338!2d32.49633010000001!3d37.9509516!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08e6776c7a085%3A0xcb83ebaf04f26c75!2zTTEgS29ueWEgQWzEscWfdmVyacWfIE1lcmtlemk!5e0!3m2!1str!2str!4v1746696193005!5m2!1str!2str', 'https://fibacp.com.tr/wp-content/uploads/2021/12/project-m1-konya-avm-cover.jpg', 'A shopping mall with stores of famous brands, a food court, a prayer room, a cinema and a children\'s playground.', 'shopping_malls'),
(10, 'Meyil Gölü', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d805936.2315257142!2d32.2250704719098!3d37.9026587357676!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d7238b8cbd5521%3A0xcdc0717cb4cf0109!2sMeyil%20Obru%C4%9Fu!5e0!3m2!1str!2str!4v1746696401342!5m2!1str!2str', 'https://yesilgazete.org/wp-content/uploads/2024/09/meyil-e1727643502456.webp', 'The slope sinkhole is a sinkhole lake located within the borders of Karapınar district of Konya province. It is 35 km NW of Karapınar and 24 km SW of Kızören Sinkhole. Its wide axis is 387 m above water, its short axis is 350 m, and it has an average diameter of 368 m. The altitude of the area is 1045 m above sea level and its depth is 31 m.', 'lakes'),
(11, 'Çıralı Göl', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d806002.9626690592!2d32.31881259862407!3d37.896564884632454!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d722c0fb6481fd%3A0xcf0eba3b3f217a94!2zw4fEsXJhbMSxIE9icnXEn3U!5e0!3m2!1str!2str!4v1746696558963!5m2!1str!2str', 'https://cdn.gokonya.com/other/ciraligolu.jpg', 'Çıralı Sinkhole is located in Akviran Plateau in the northwest of Yenikent Township of Karapınar district of Konya. The lake, which is in a limestone layer with a diameter of approximately 250 m, has a steep bowl shape with edges 80 m high. The depth of the sinkhole is 125 meters. The depth of the lake in the sinkhole is 35 m.\r\n', 'lakes'),
(12, 'Meke Gölü', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1613250.0553139523!2d31.70533104015099!3d37.839718133680556!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d772c9d105af39%3A0x853fc6da4fe69510!2zTWVrZSBHw7Zsw7w!5e0!3m2!1str!2str!4v1746696694153!5m2!1str!2str', 'https://image.milimaj.com/i/milliyet/75/869x477/5f6c67fc55427e0f9c07361c.jpg', 'Meke Maar Lake is a lake with small islands in the middle, formed by a volcanic gas explosion that filled a maar with water in the Karapınar district of Konya. It is located on the Karapınar Plain, 2 km inside the junction at the 7th km of the Karapınar-Ereğli road.', 'lakes'),
(13, 'Acı Göl', 'https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3156.1073512069283!2d33.658913075946195!3d37.71715797199998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMzfCsDQzJzAxLjgiTiAzM8KwMzknNDEuNCJF!5e0!3m2!1str!2str!4v1746696996866!5m2!1str!2str', 'https://karapinargezirehberi.com.tr/wp-content/uploads/2022/08/DJI_0836.jpg', 'Acıgöl is a volcanic maar lake located within the borders of Karapınar district of Konya province. It is located in the Karapınar Plain, northeast of Meke Crater Lake. It is on the 8th km of the Karapınar-Ereğli road. Its altitude above sea level is 988 m, its width is between 1750 m-1250 m, the ellipse-shaped lake has an area of ​​1.2 km² and a depth of 300 m.', 'lakes'),
(14, 'Tuz Gölü', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d801441.4124344073!2d32.221958339501505!3d38.31122749741164!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d46bcf739b797d%3A0xda5f91ff31d3aa34!2zVHV6IEfDtmzDvA!5e0!3m2!1str!2str!4v1746697136061!5m2!1str!2str', 'https://bahcehavuz.com/f/2022/07/tuz-golu.jpg', 'Salt Lake is a salt lake located in the Central Anatolia Region of Türkiye, where the borders of Ankara, Konya and Aksaray provinces intersect. 40% of Türkiye\'s salt needs are provided by this lake.', 'lakes'),
(15, 'Mahkeme Hamamı', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.4663600936183!2d32.498165199999995!3d37.872775!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d0850f49d0d7f7%3A0xd151f6b23af239a3!2sMahkeme%20Hamam%C4%B1!5e0!3m2!1str!2str!4v1746972468377!5m2!1str!2str', 'https://konyabulteni.com/wp-content/uploads/2020/03/MAHKEME-HAMAMI.jpg', NULL, 'baths'),
(16, 'Tarihi Ahmet Efendi Hamamı', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.6138544387527!2d32.5015134!3d37.8693247!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d085da01ff2ac7%3A0x1fdf86431e43aed8!2sTarihi%20Ahmet%20Efendi%20Hamam%C4%B1!5e0!3m2!1str!2str!4v1746972611744!5m2!1str!2str', 'https://desainsaat.com.tr/upload/projeler/mbl_20210527-48366914.JPG', NULL, 'baths'),
(17, 'Beyhekim Ağız ve Diş Sağlığı Merkezi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d50392.95648658682!2d32.40837173476365!3d37.8705896718254!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d085aecc13cbff%3A0x13b9ed533f6ca1f8!2zQmV5aGVraW0gQcSfxLF6IHZlIERpxZ8gU2HEn2zEscSfxLEgTWVya2V6aQ!5e0!3m2!1str!2str!4v1746973387968!5m2!1str!2str', 'https://www.hastanelerim.com/upload/HastaneResim/beyhekim-agiz-ve-dis-sagligi-merkezi.webp', NULL, 'hospitals'),
(18, 'Konya Numune Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.183766426997!2d32.489862599999995!3d37.879384900000005!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d085a0889d6413%3A0x55ef435519a42923!2sKonya%20Numune%20Hastanesi!5e0!3m2!1str!2str!4v1746973512419!5m2!1str!2str', 'https://www.hastanelerim.com/upload/HastaneResim/konya-numune-hastanesi.webp', NULL, 'hospitals'),
(19, 'Konya Karatay Ağız ve Diş Sağlığı Merkezi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.6969905093015!2d32.503051899999996!3d37.867379799999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08504d69f21b3%3A0xb0f7e1581976e8c5!2zS29ueWEgS2FyYXRheSBBxJ_EsXogdmUgRGnFnyBTYcSfbMSxxJ_EsSBNZXJrZXpp!5e0!3m2!1str!2str!4v1746976489869!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ-ja3eDtveqmVFObdwfMm7RrSRGEISQbTsHg&s', NULL, 'hospitals'),
(20, 'Dr. Ali Kemal Belviranlı Kadın Doğum ve Çocuk Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3147.8451496323783!2d32.501068!3d37.910682!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08f9ae344ae4f%3A0x995e7c388f581633!2sDr.%20Ali%20Kemal%20Belviranl%C4%B1%20Kad%C4%B1n%20Do%C4%9Fum%20ve%20%C3%87ocuk%20Hastanesi!5e0!3m2!1str!2str!4v1746976690077!5m2!1str!2str', 'https://www.hastanelerim.com/upload/HastaneResim/dr-ali-kemal-belviranli-kadin-dogum-ve-cocuk-hastaliklari-hastanesi.webp', NULL, 'hospitals'),
(21, 'Konya Ağız Ve Diş Sağlığı Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3146.1892193236235!2d32.4925853!3d37.9493676!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08fb0f924b41d%3A0x99acd4e386d77f77!2zS29ueWEgQcSfxLF6IFZlIERpxZ8gU2HEn2zEscSfxLEgSGFzdGFuZXNp!5e0!3m2!1str!2str!4v1746976769205!5m2!1str!2str', 'https://www.hastanelerim.com/upload/HastaneResim/konya-agiz-ve-dis-sagligi-hastanesi.webp', NULL, 'hospitals'),
(22, 'Konya Şehir Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3150.09899659577!2d32.550327200000005!3d37.857974!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d09ac8b9fb364d%3A0x1ba5a9b27477a66c!2sKonya%20%C5%9Eehir%20Hastanesi!5e0!3m2!1str!2str!4v1746976868551!5m2!1str!2str', 'https://cdnuploads.aa.com.tr/uploads/Contents/2020/07/17/thumbs_b_c_24f754195ea50311f5bfb197cc644ce0.jpg', NULL, 'hospitals'),
(23, 'Sağlık Bilimleri Üniversitesi Beyhekim Eğitim ve Araştırma Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6473.129424405708!2d32.47600411260529!3d37.99052243864195!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08e6776c7a085%3A0x4042d6c0a1dbba53!2sSa%C4%9Fl%C4%B1k%20Bilimleri%20%C3%9Cniversitesi%20Beyhekim%20E%C4%9Fitim%20ve%20Ara%C5%9Ft%C4%B1rma%20Hastanesi!5e0!3m2!1str!2str!4v1746977052604!5m2!1str!2str', 'https://www.hastanelerim.com/upload/HastaneResim/beyhekim-egitim-ve-arastirma-hastanesi.webp', NULL, 'hospitals'),
(24, 'İçeriçumra İlçe Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3162.28737822584!2d32.657488199999996!3d37.571850100000006!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14da7245aa96825b%3A0x12e6bfc0209564f2!2zxLDDp2VyacOndW1yYSDEsGzDp2UgRGV2bGV0IEhhc3RhbmVzaQ!5e0!3m2!1str!2str!4v1746977360001!5m2!1str!2str', 'https://ahbmedya.com/wp-content/uploads/2025/04/icericumra-ilce-devlet-hastanesi-5231.jpg', NULL, 'hospitals'),
(25, 'Sarayönü Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3132.800446518395!2d32.407855100000006!3d38.260934!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d0f9ae13fe2add%3A0x5258c72959ec654b!2sSaray%C3%B6n%C3%BC%20Devlet%20Hastanesi!5e0!3m2!1str!2str!4v1746977468339!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRx-_mFlvA5CPYkbaFT3x8qeUNBKC5DEsU_fA&s', NULL, 'hospitals'),
(26, 'Kadınhanı Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3133.7759473454953!2d32.2331362!3d38.238306099999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d05bb064d9e449%3A0xa36baf186af60c88!2sKad%C4%B1nhan%C4%B1%20Devlet%20Hastanesi!5e0!3m2!1str!2str!4v1746977636207!5m2!1str!2str', 'https://koyuncu.com/uploads/kurumsal/sorumluluk-ef303c79.jpg', NULL, 'hospitals'),
(27, 'Çumra Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3162.2418853522295!2d32.7456561!3d37.5729215!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14da0ceb8ec0b335%3A0xdaacf72bcaa422bb!2s%C3%87umra%20Devlet%20Hastanesi!5e0!3m2!1str!2str!4v1746977706088!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTCELT6qbJUTAbub_h-zmwbrgxOMNSu9D4Z6g&s', NULL, 'hospitals'),
(28, 'Akören Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3167.765569033113!2d32.3572117!3d37.4426425!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14da5f003526be4b%3A0x58a8f2a0fc8e983!2sAk%C3%B6ren%20Devlet%20Hastanesi!5e0!3m2!1str!2str!4v1746977824443!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQNrQXRFDPyONbxJ1vzE6WhICFePZpPJzaRrg&s', NULL, 'hospitals'),
(29, 'Altınekin İlçe Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3130.7483529219417!2d32.866789000000004!3d38.3084978!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d12670f64cb847%3A0x965631cc589b46aa!2sAlt%C4%B1nekin%20%C4%B0l%C3%A7e%20Devlet%20Hastanesi!5e0!3m2!1str!2str!4v1746977908848!5m2!1str!2str', 'https://www.hastanelerim.com/upload/HastaneResim/altinekin-ilce-devlet-hastanesi.webp', NULL, 'hospitals'),
(30, 'Beyşehir Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3158.216899328228!2d31.737115799999998!3d37.6676109!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14dac9e12f539f05%3A0x6389bda029bd2e19!2sBey%C5%9Fehir%20Devlet%20Hastanesi!5e0!3m2!1str!2str!4v1746978033888!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTgyKNh3aQwNx35VyQrW7dz-xOyXuundNtBzQ&s', NULL, 'hospitals'),
(31, 'Dr. Vefa Tanır Ilgın Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3131.7479804244686!2d31.8949038!3d38.2853345!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d03e9ca202f299%3A0x2861d2c8940ebfb0!2sDr.%20Vefa%20Tan%C4%B1r%20Ilg%C4%B1n%20Devlet%20Hastanesi!5e0!3m2!1str!2str!4v1746978070548!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT_Ab1sB7twjiKdSp8PEDdPOsLM-Uy6BqkH2Q&s', NULL, 'hospitals'),
(32, 'Güneysınır Vali İhsan Dede İlçe Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3174.5904604049647!2d32.7204897!3d37.2811375!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14da38a0e52f71f9%3A0x472f15857eb42e43!2zR8O8bmV5c8SxbsSxciBWYWxpIMSwaHNhbiBEZWRlIMSwbMOnZSBIYXN0YW5lc2k!5e0!3m2!1str!2str!4v1746978205044!5m2!1str!2str', 'https://www.kanariyorum.org/wp-content/uploads/2021/07/guneysinir-vali-ihsan-dede-ilce-hastanesi-3194.jpg', NULL, 'hospitals'),
(33, 'Doğanhisar Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3137.933287096274!2d31.6849246!3d38.1417442!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d084ef08878125%3A0x410c380e75aebf2b!2sDo%C4%9Fanhisar%20Devlet%20Hastanesi!5e0!3m2!1str!2str!4v1746978289156!5m2!1str!2str', 'https://pbs.twimg.com/profile_images/1158127286278905856/64OzksKC_400x400.jpg', NULL, 'hospitals'),
(34, 'Seydişehir Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3168.3203213906163!2d31.831014999999997!3d37.429537!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14dada15d188a55f%3A0x38b5000a44a3fc67!2sSeydi%C5%9Fehir%20Devlet%20Hastanesi!5e0!3m2!1str!2str!4v1746978437053!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRFWpCVCi2HpS4_htgCcol20i3FZs4UdQGLjw&s', NULL, 'hospitals'),
(35, 'Hüyük Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3145.7759335098704!2d31.5862725!3d37.9590175!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14c55488efcb8945%3A0x524c98d8405ac0d5!2sH%C3%BCy%C3%BCk%20Devlet%20Hastanesi!5e0!3m2!1str!2str!4v1746978518418!5m2!1str!2str', 'https://www.hastanelerim.com/upload/HastaneResim/huyuk-devlet-hastanesi.webp', NULL, 'hospitals'),
(36, 'Bozkır Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3178.4539032913785!2d32.227849!3d37.189446999999994!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14db025a88be107d%3A0xff4677da41c70fb6!2sBozk%C4%B1r%20Devlet%20Hastanesi!5e0!3m2!1str!2str!4v1746978660084!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQs_5xIXrmWkUmR5e_fNMpuXeusj_cyNiqMbg&s', NULL, 'hospitals'),
(37, 'Tuzlukçu Şehit Halim Ünal İlçe Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3123.5050771235656!2d31.626309300000003!3d38.4759859!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cfd7fe1cd1d9df%3A0xe6002e2c67e219f2!2zVHV6bHVrw6d1IMWeZWhpdCBIYWxpbSDDnG5hbCDEsGzDp2UgRGV2bGV0IEhhc3RhbmVzaQ!5e0!3m2!1str!2str!4v1746978739437!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSLxWqn6yiPNSZwmiV0ObI7BDbSviSPU2tvHg&s', NULL, 'hospitals'),
(38, 'Derebucak İlçe Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3169.965168353173!2d31.5036911!3d37.390656!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14c4d6f66f644deb%3A0x36de1aa93ed5e33a!2sDerebucak%20%C4%B0l%C3%A7e%20Hastanesi!5e0!3m2!1str!2str!4v1746978885438!5m2!1str!2str', 'https://haberonses.com/content/uploads/haberler/2025/04/hastane-0-1744278820.jpeg', NULL, 'hospitals'),
(39, 'Cihanbeyli Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3115.2501568838607!2d32.9214992!3d38.666118600000004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d14fc420315245%3A0x879d2fc68c7ccbb8!2sCihanbeyli%20Devlet%20Hastanesi!5e0!3m2!1str!2str!4v1746978972836!5m2!1str!2str', 'https://www.hastanelerim.com/upload/HastaneResim/cihanbeyli-devlet-hastanesi.webp', NULL, 'hospitals'),
(40, 'HADİM DEVLET HASTANESİ', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3186.8951195152063!2d32.464431399999995!3d36.98843660000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14dba5fa84c5a2a5%3A0xfd945dccd7859ec6!2sHAD%C4%B0M%20DEVLET%20HASTANES%C4%B0!5e0!3m2!1str!2str!4v1746979124172!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcScNL5Ld0mf5VyGdf9eAoEVz1wQYjLz42RrUA&s', NULL, 'hospitals'),
(41, 'Akşehir Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3129.1643566838025!2d31.4425117!3d38.3451778!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cfe84235b8198f%3A0x32c0269fd590fc99!2sAk%C5%9Fehir%20Devlet%20Hastanesi!5e0!3m2!1str!2str!4v1746979190957!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTsoGqSjLKwoy5X6pxU68GlKXbCW_DO1zv3Nw&s', NULL, 'hospitals'),
(42, 'Karapınar Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3156.252548125376!2d33.5663452!3d37.7137495!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d76ccbec2f99b5%3A0x122a2419c0406216!2sKarap%C4%B1nar%20Devlet%20Hastanesi!5e0!3m2!1str!2str!4v1746979284290!5m2!1str!2str', 'https://www.hastanelerim.com/upload/HastaneResim/karapinar-devlet-hastanesi.webp', NULL, 'hospitals'),
(43, 'Akşehir Ağız ve Diş Sağlığı Merkezi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3128.755202689054!2d31.420475800000002!3d38.35464760000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cfe8422fa8cdef%3A0xedced56bb4c3854c!2zQWvFn2VoaXIgQcSfxLF6IHZlIERpxZ8gU2HEn2zEscSfxLEgTWVya2V6aQ!5e0!3m2!1str!2str!4v1746979356361!5m2!1str!2str', 'https://www.hastanelerim.com/upload/HastaneResim/aksehir-agiz-ve-dis-sagligi-merkezi.webp', NULL, 'hospitals'),
(44, 'Taşkent İlçe Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3189.5430059627965!2d32.4948014!3d36.925189499999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14dba54b0b922d6f%3A0x1a3c66bab5eaa2a1!2zVGHFn2tlbnQgxLBsw6dlIERldmxldCBIYXN0YW5lc2k!5e0!3m2!1str!2str!4v1746979796311!5m2!1str!2str', 'https://pbs.twimg.com/media/EtdXIbPWYAER4lJ.jpg:large', NULL, 'hospitals'),
(45, 'Yeniceoba İlçe Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3106.5258962941803!2d32.7887465!3d38.86620819999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d3e1e68540606d%3A0xed3d2ed9eee9b331!2sYeniceoba%20%C4%B0l%C3%A7e%20Devlet%20Hastanesi!5e0!3m2!1str!2str!4v1746979889002!5m2!1str!2str', 'https://www.hastanelerim.com/upload/HastaneResim/cihanbeyli-yeniceoba-entegre-saglik-merkezi.webp', NULL, 'hospitals'),
(46, 'Emirgazi İlçe Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3148.667431725664!2d33.830272!3d37.891459499999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d7aafeb3b58305%3A0x383af1b76dfb9904!2sEmirgazi%20%C4%B0l%C3%A7e%20Devlet%20Hastanesi!5e0!3m2!1str!2str!4v1746980021795!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSzTRa9CC9H-H0xmDAL0V9ysoeGQQUuOubbtw&s', NULL, 'hospitals'),
(47, 'Çeltik Şehit Ramazan GÜLLE İlçe devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3099.768972194116!2d31.792164900000003!3d39.0205833!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d1e54bbe06f147%3A0x2fd9d460ef2bfc9b!2zw4dlbHRpayDFnmVoaXQgUmFtYXphbiBHw5xMTEUgxLBsw6dlIGRldmxldCBIYXN0YW5lc2k!5e0!3m2!1str!2str!4v1746980112162!5m2!1str!2str', 'https://www.hastanelerim.com/upload/HastaneResim/celtik-sehit-jandarma-uzman-cavus-ramazan-gulle-ilce-devlet-hastanesi.webp', NULL, 'hospitals'),
(48, 'Ereğli Devlet Hastanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3166.638711484694!2d34.043884999999996!3d37.4692514!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d79141217745bd%3A0x96fccf3c92bc1012!2sEre%C4%9Fli%20Devlet%20Hastanesi!5e0!3m2!1str!2str!4v1746980233028!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTokhKrJ5Z6xEiuWQAPf3t8q8-b9cZU5Hf_Sg&s', NULL, 'hospitals'),
(49, 'Aya Eleni Kilisesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1573.603644348619!2d32.411534786224394!3d37.92558758240934!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08627ec23b75b%3A0x4e2e88cc30316e09!2sAya%20Eleni%20Kilisesi!5e0!3m2!1str!2str!4v1746980442664!5m2!1str!2str', 'https://muzeler.org/images/google-place-images/aya-eleni-kilisesi-muzesi.jpg', 'Arhangelos Mihael Church, also known as Aya Elenia Church, is a historical church located in the Sille Neighborhood of Konya. It was built in 327 AD by Helena, the mother of Byzantine Emperor Constantine. This church is known as one of the first churches in Anatolia.', 'churches'),
(50, 'Hac Kilise', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3158.2792126426302!2d32.213658599999995!3d37.666146499999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14da8f992f82fc9d%3A0xd23aa1a5a1199c6!2sHac%20Kilise!5e0!3m2!1str!2str!4v1746980573423!5m2!1str!2str', 'https://cdn.gokonya.com/other/aya-elena-kilisesi410x530.jpg', 'The ancient city of Kilistra, located in the Hatunsaray town of Meram district of Konya today, has a high importance in terms of Early and Middle Period Christian history due to the church it houses. Although the city was planned as a Roman military base when it was founded, in later years, especially after St. Paul and Barnabas fled from Konya and came to Lystra to start preaching, it was filled with churches and temples due to the increasing Christian population.', 'churches'),
(51, 'Akşemsettin halk kütüphanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3148.781609900623!2d32.4547613!3d37.8887897!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08543c21da9d1%3A0xeb8aabd0f0d760c3!2zQWvFn2Vtc2V0dGluIGhhbGsga8O8dMO8cGhhbmVzaQ!5e0!3m2!1str!2str!4v1747057454940!5m2!1str!2str', 'https://www.yenimeram.com.tr/wp-content/uploads/2024/12/6772e9cc45c84_aksemsettin-kutuphane-ve-egitim-destek-merkezi-konforlu-yapisiyla-ogrencilere-hizmet-veriyor-2878.jpg', NULL, 'libraries'),
(52, 'İl Halk Kütüphanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.369054511166!2d32.490074199999995!3d37.8750511!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d085a7bfc1059b%3A0x516e8c7bab03cd8b!2zS29ueWEgxLBsIEhhbGsgS8O8dMO8cGhhbmVzaQ!5e0!3m2!1str!2str!4v1747057599281!5m2!1str!2str', 'https://www.kulturportali.gov.tr/repoKulturPortali/Dokumanlar/Resim28_20170314102835755.jpg?format=jpg&quality=50', NULL, 'libraries'),
(53, 'Selçuklu Belediyesi Kop Çocuk Kütüphanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3147.8319029541635!2d32.4991912!3d37.910991599999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08f18001ee12d%3A0x729093e48144857a!2zU0VMw4dVS0xVIEJFTEVExLBZRVPEsCBLT1Agw4dPQ1VLIEvDnFTDnFBIQU5FU8Sw!5e0!3m2!1str!2str!4v1747057798996!5m2!1str!2str', 'https://selcukludegerleregitimi.com/wp-content/uploads/2019/04/21-1.jpg', NULL, 'libraries'),
(54, 'Çumra İlçe Halk Kütüphanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3162.665897701649!2d32.7835355!3d37.5629346!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14da0c404999ec5b%3A0xca806af2c40f1e2b!2zw4d1bXJhIMSwbMOnZSBIYWxrIEvDvHTDvHBoYW5lc2k!5e0!3m2!1str!2str!4v1747057911237!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS_w3dkBZgMNygkXRaRfCatW_moEi5MX-K0sw&s', NULL, 'libraries'),
(55, 'Beyşehir İlçe Halk Kütüphanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3158.1702012870146!2d31.714534499999996!3d37.6687083!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14daca1c9b4c90bd%3A0x1d95bec5455175f1!2zQmV5xZ9laGlyIMSwbMOnZSBIYWxrIEvDvHTDvHBoYW5lc2k!5e0!3m2!1str!2str!4v1747058075878!5m2!1str!2str', 'https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEhSLcxPihybuI4xYotCQojXTvYW2DcziYcSHY-kpdz5ax7M4SBNvRaaW5ijHdDts_DyV6ul80qZ1GwZ_oJE_PwyXP6aFk5b9QFSWys6dU1U_xzBtTnvWXGf-w_kDS7Cxvf4vae26HmJw4Y/s1600/kutuphane.jpg', NULL, 'libraries'),
(56, 'Prof. Dr. Erol Güngör Kütüphanesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3142.9847197594027!2d32.511938!3d38.024135699999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08d147f761bcf%3A0x8b7ccb2aa8dba9b1!2zUHJvZi4gRHIuIEVyb2wgR8O8bmfDtnIgS8O8dMO8cGhhbmVzaQ!5e0!3m2!1str!2str!4v1747058261671!5m2!1str!2str', 'https://konyabulteni.com/wp-content/uploads/2020/03/EROL-G%C3%9CNG%C3%96R-K%C3%9CT%C3%9CPHANES%C4%B0-850x345.png', NULL, 'libraries'),
(57, 'Tınaztepe Mağarası', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3175.9821872034977!2d31.92672!3d37.248130100000004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d0849bbab024fd%3A0xdabce1b62812bda5!2sTINAZTEPE%20MA%C4%9EARASI!5e0!3m2!1str!2str!4v1747058643584!5m2!1str!2str', 'https://upload.wikimedia.org/wikipedia/commons/7/77/T%C4%B1naztepe_Ma%C4%9Faralar%C4%B1..jpg', 'Tınaztepe Caves are located in Seydişehir, Konya. It is the third largest cave in the world and the largest in Türkiye. Its total length is 22 km, and the section that can be visited is 1580 meters. It is a completely horizontal cave except for the 64-meter descent at the end. It was opened in 2004 as a Cave Recreation Facilities.', 'caves'),
(58, 'Balatini Mağarası', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3171.327460296805!2d31.5890567!3d37.3584279!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14c4d4fa29360ff5%3A0xc057769b74c0106e!2zQmFsYXRpbmkgTWHEn2FyYXPEsQ!5e0!3m2!1str!2str!4v1747058892999!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRqnWY-LMzCVsqDp7WhXPkkT0Qo8CbFk41g3g&s', 'Balatini, the longest cave in Konya, is known as the longest, most comprehensive, most beautiful and most impressive cave in the region with a length of 1,850 meters and a height of 45 meters.', 'caves'),
(59, 'Körük İni Mağarası', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3171.7460095778365!2d31.6272193!3d37.348521399999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14c4d5702c9500af%3A0x6843b63178e79a8f!2zS8O2csO8ayDEsG5pIE1hxJ9hcmFzxLE!5e0!3m2!1str!2str!4v1747059073864!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR8rs-a7E-aVxXVrqIfF50u_oLuhHozXynNgw&s', 'Körükini Cave is located in the Derebucak district of Konya, within the Çamlık National Park. It forms a semi-active underground cave system with Suluin Cave, stretching nearly 2 kilometers. A stream flows through the cave, allowing for boat exploration inside, making it a unique destination for nature and adventure lovers.', 'caves'),
(60, 'İnce Minare Taş Eserler Müzesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.4622304466807!2d32.4899749!3d37.872871599999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d085a842c00001%3A0x5e8c95cd7d33d02f!2zxLBuY2UgTWluYXJlIFRhxZ8gRXNlcmxlciBNw7x6ZXNp!5e0!3m2!1str!2str!4v1747059331698!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSSIHxShQOSAha55wDZjbGEhSGjEGymyImzTw&s', 'İnce Minareli Madrasa is located in the Selçuklu District of Konya Province, west of Alaaddin Hill. It was built in 663 AH by the Vizier Sahip Ata Fahrettin Ali during the reign of Seljuk Sultan II. İzzeddin Keykavus to teach the science of hadith.', 'museums'),
(61, 'Konya Etnografya Müzesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.7262148676978!2d32.4915833!3d37.8666961!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d085aa87654227%3A0xfffef2c2ce3ee40a!2sKonya%20Etnografya%20M%C3%BCzesi!5e0!3m2!1str!2str!4v1747059472670!5m2!1str!2str', 'https://cdn.gokonya.com/other/bka1726.jpg', 'The Konya Ethnography Museum was first built for educational purposes and was opened as an Ethnography Museum in 1975.', 'museums'),
(62, 'Konya Arkeoloji Müzesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.671326391044!2d32.49351!3d37.867980200000005!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08500b8f14a59%3A0x8d3cbb08881bc0c!2sKonya%20Arkeoloji%20M%C3%BCzesi!5e0!3m2!1str!2str!4v1747059677620!5m2!1str!2str', 'https://cdn.gokonya.com/other/1-bka1682.jpg', 'Konya Archaeology Museum is an archaeology museum founded in Konya in 1901. It is the second oldest archaeology museum in Türkiye after the Istanbul Archaeology Museum. The museum exhibits artifacts from the Neolithic Age, Early Bronze Age, Middle Bronze Age, Iron Classical, Hellenistic, Roman and Byzantine Periods.', 'museums'),
(63, 'Mevlana Müzesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.5538628990507!2d32.504999!3d37.8707281!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d0851041d7b9a3%3A0x843bb18685ba9410!2sMevlana%20M%C3%BCzesi!5e0!3m2!1str!2str!4v1747059783293!5m2!1str!2str', 'https://kulturportali.gov.tr/contents/images/Mevlana%20M%C3%BCzesi%20(2)%20kopya.jpg', 'Mevlana Museum is a museum located in Konya, which was formerly Mevlana\'s lodge and has been operating since 1926. It is also known as the \"Mevlana Tomb\". The Green Dome, or Mevlana\'s tomb, is built on four thick columns.', 'museums'),
(64, 'Karatay Otobüs Terminali', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.811902016411!2d32.5036677!3d37.864691400000005!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d0851cadd436cd%3A0x5e621956404d8b95!2sKaratay%20Otob%C3%BCs%20Terminali!5e0!3m2!1str!2str!4v1747060360026!5m2!1str!2str', 'https://sepet.konya.bel.tr/kbb/kbb/resim/hizmetbina/229/fBsvo2OBFGRIeQdoqgRIVj1w9vr3p9AAwtduL5ee.jpg', NULL, 'busterminals'),
(65, 'Konya Şehirlerarası Otobüs Terminali', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3146.131702397235!2d32.5095096!3d37.950710699999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08e416deb3a6d%3A0x2f65808b81e6591c!2sKonya%20%C5%9Eehirleraras%C4%B1%20Otob%C3%BCs%20Terminali!5e0!3m2!1str!2str!4v1747060478813!5m2!1str!2str', 'https://sepet.konya.bel.tr/terminal/resim/galeri/bf3f43200e357c55531c4ed317edef28.jpg', NULL, 'busterminals'),
(66, 'Kulu Otogarı', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3096.467154809779!2d33.07722220000001!3d39.095833299999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d38a9e728c5951%3A0x8b71a5558b41d9d6!2sKulu%20Otogar%C4%B1!5e0!3m2!1str!2str!4v1747060563945!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT3I7lySsOnw6WK4j3p4p5u0YIm-9tCGIipig&s', NULL, 'busterminals'),
(67, 'Ereğli Otogarı', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3164.3155054893004!2d34.0358734!3d37.5240593!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d796f6717ff921%3A0x59ece163a64e36e4!2zRXJlxJ9saSBPdG9nYXLEsQ!5e0!3m2!1str!2str!4v1747060642230!5m2!1str!2str', 'https://sepet.konya.bel.tr/kbb/kbb/resim/hizmetbina/233/AVRY4dWpC2dr0R3xwNYzuHjDOfoPdWF2eyOVpZzV.jpg', NULL, 'busterminals'),
(68, 'Beyşehir Otogarı ', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3157.071654838687!2d31.7248895!3d37.6945162!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14dab60b71650185%3A0xe2767c51a55e013!2zQmV5xZ9laGlyIE90b2dhcsSxIC8gSGFyZWtldCDFnmVmbGnEn2k!5e0!3m2!1str!2str!4v1747060728487!5m2!1str!2str', 'https://sepet.konya.bel.tr/kbb/kbb/resim/hizmetbina/231/wgBwktnfaG2aaiMti2XZJtDcGRpyshwRswt2xUlq.jpg', NULL, 'busterminals'),
(69, 'Seydişehir Otogarı', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3168.1561500788257!2d31.851803399999998!3d37.4334158!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14dada4bee7235db%3A0xb48d574e8d90d4e0!2zU2V5ZGnFn2VoaXIgT3RvZ2FyxLE!5e0!3m2!1str!2str!4v1747060795063!5m2!1str!2str', 'https://sepet.konya.bel.tr/kbb/kbb/resim/hizmetbina/239/GtXHHTT0ItNnneHt4YYPym0aj2adfB42ErP2wWAg.jpg', NULL, 'busterminals'),
(70, 'Konya Tropikal Kelebek Bahçesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3146.2320122340716!2d32.4615916!3d37.948368300000006!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08f2770a72ced%3A0x3a395c06ca6f41b7!2sKonya%20Tropikal%20Kelebek%20Bah%C3%A7esi!5e0!3m2!1str!2str!4v1747062892182!5m2!1str!2str', 'https://konyatropikalkelebekbahcesi.com/storage/galleries/January2022/3n8GfXIFeVq3aiJo1irw.jpg', NULL, 'parks'),
(71, 'Japon Kyoto Parkı', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3144.942323706942!2d32.5185385!3d37.9784753!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08de63b85f5fd%3A0xed474bf3da0f316a!2sJapon%20Kyoto%20Park%C4%B1!5e0!3m2!1str!2str!4v1747062986863!5m2!1str!2str', 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/0b/19/f3/a1/kyoto-japon-parki.jpg?w=1200&h=1200&s=1', NULL, 'parks'),
(72, 'Kültür Park', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.3663183744447!2d32.489148899999996!3d37.875115099999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d085a632d6cd91%3A0xa29477839fe600e8!2zS8O8bHTDvHIgUGFyaw!5e0!3m2!1str!2str!4v1747063072444!5m2!1str!2str', 'https://sepet.konya.bel.tr/kbb/kbb/resim/hizmetbina/191/wzPGPgJmjprHOCRqrD2S4tvTa5pJ9vwc1i86oCgE.jpg', NULL, 'parks'),
(73, '80 Binde Devr-i Alem Parkı', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.306636615454!2d32.41495179999999!3d37.829706699999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08117c8890b21%3A0x2f7f6f17a78c7859!2s80%20Binde%20Devr-i%20Alem%20Park%C4%B1%20-%20Meram%20Belediyesi!5e0!3m2!1str!2str!4v1747063201885!5m2!1str!2str', 'https://cdn.gokonya.com/other/80-binde-devri-alem-parki-1.jpg', NULL, 'parks'),
(74, 'Nasreddin Hoca Gülmece Parkı', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3128.681933248163!2d31.416591599999997!3d38.35634319999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cfe84402a2194f%3A0x56244db0224db9f4!2sNasreddin%20Hoca%20G%C3%BClmece%20Park%C4%B1!5e0!3m2!1str!2str!4v1747063297910!5m2!1str!2str', 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/09/67/8b/d3/nasreddin-hoca-gulmece.jpg?w=1200&h=-1&s=1', NULL, 'parks'),
(75, 'Türk Yıldızları Parkı', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3145.841294961611!2d32.5591157!3d37.957491499999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d091f3e19c7e2f%3A0x4de2ff86ed7df874!2zVMO8cmsgWcSxbGTEsXpsYXLEsSBQYXJrxLE!5e0!3m2!1str!2str!4v1747063386886!5m2!1str!2str', 'https://cdn.gokonya.com/other/1-turk-yildizlari-parki.jpg', NULL, 'parks'),
(76, 'Alaaddin Keykubad Camii', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.442150658977!2d32.4928914!3d37.8733413!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d0850807b82581%3A0x7898dc06956abf41!2sAlaaddin%20Keykubad%20Camii!5e0!3m2!1str!2str!4v1747064192883!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRT0Aj2LhE2X647Iw2S29tWARNwrI50oYLSxQ&s', 'Alaeddin Mosque is a structure built on the mound called Alaeddin Hill in Konya during the Anatolian Seljuk State period as the city\'s grand mosque. It is the largest and oldest mosque in Konya.', 'cami'),
(77, 'Şemsi Tebrizi Camii ve Türbesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.427713772156!2d32.4975319!3d37.873678999999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08508d2ee062f%3A0xef09081a23cae661!2s%C5%9Eemsi%20Tebrizi%20Camii%20ve%20T%C3%BCrbesi!5e0!3m2!1str!2str!4v1747064303271!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRQzwJpqXpP3D34n8KfjC9Jx6twRvMymWaulQ&s', 'The mosque houses the tomb of the venerable poet, who lived in the 12th century, covered with an ornately embroidered fabric.', 'cami'),
(78, 'Sahib-i Ata Cami', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.6766011564455!2d32.494187!3d37.8678568!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08500d2e15ed1%3A0xb25d85c658e0d117!2sSahib-i%20Ata%20Cami!5e0!3m2!1str!2str!4v1747064402747!5m2!1str!2str', 'https://cdn.gokonya.com/other/1-img5583.jpg', 'The architect of the complex, which was built in 1277 by Sahib Ata Fahreddin Ali, one of the viziers of the Anatolian Seljuk State, was Keluk b. Abdullah. The complex layout plan includes the mosque in the north, the tomb containing the graves of Fahreddin Ali, his wife and children, built adjacent to the mihrab wall of the mosque, the hankah adjacent to the southern wall of the tomb, and a double bathhouse just across the road.', 'cami'),
(79, 'Kapu Camii', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.589668252268!2d32.499318099999996!3d37.8698905!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d0850686779499%3A0x45db145387e7aabb!2sKapu%20Camii!5e0!3m2!1str!2str!4v1747064537581!5m2!1str!2str', 'https://www.kulturportali.gov.tr/repoKulturPortali/large/SehirRehberi//GezilecekYer/20181206143850050_IMG_5943.JPG?format=jpg&quality=50', 'Kapu Mosque is a historical mosque in Konya dating back to the 17th century Ottoman period. It is the largest mosque in the city among the Ottoman mosques. The mosque, located on Sarraflar Street in the central Karatay district, is owned by the General Directorate of Foundations and is active under the Karatay Mufti\'s Office.', 'cami'),
(80, 'İplikçi Camii', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.505360448178!2d32.4967253!3d37.8718627!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d08508a86413b3%3A0xe6ecb673d42f9d28!2zxLBwbGlrw6dpIENhbWlp!5e0!3m2!1str!2str!4v1747064640171!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR7ilAr-tSA51jbmCB-9k0bE4q3uYAn3hWK5Q&s', 'The mosque, built in 1201-2 AD (598 AH) to accommodate Friday prayers for the surrounding area, is considered one of the first examples of the mosque layout adopted by the Seljuk Sultanate of Rum in the 13th century.It is also one of just two Seljuk-era mosques in Anatolia built using bricks.', 'cami'),
(81, 'Karatay Medresesi', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3149.3717265158907!2d32.49286540000001!3d37.8749886!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d085083a582ca9%3A0xfc612cafa3826e04!2sKaratay%20Medresesi!5e0!3m2!1str!2str!4v1747064779521!5m2!1str!2str', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTB8N5aFQ14kcGFbHV233usfeMpR_2pLQmVVw&s', 'Karatay Madrasa is a Seljuk period building in Konya. The madrasa is located in Karatay district, Ferhuniye Neighborhood, Adliye Boulevard.', 'cami');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `things to do`
--

CREATE TABLE `things to do` (
  `par` int(20) NOT NULL,
  `baslik` varchar(100) NOT NULL,
  `mekan_resim` varchar(800) NOT NULL,
  `mekan_aciklama` varchar(2000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `things to do`
--

INSERT INTO `things to do` (`par`, `baslik`, `mekan_resim`, `mekan_aciklama`) VALUES
(1, 'Visit the Mevlana Museum', 'https://www.novo-monde.com/app/uploads/2019/06/mosque-turquie-768x618.jpg', 'This is Konya\'s most famous museum. In fact, it is more like a museum and a mausoleum. It is here that Mevlana\'s grave is located and this makes it a very popular place of pilgrimage. We will admit that we regretted the lack of explanations about Mevlana\'s life, but we saw that there were audio-guides. In our opinion it is a good idea to take them (even if we won\'t be able to tell you what they say, because unfortunately the rental counter was closed during our visit).'),
(2, 'Get on top of Alaaddin Hill', 'https://www.novo-monde.com/app/uploads/2019/06/alaaddin-768x600.jpg', 'It\'s a small artificial hill in the heart of the city. From its summit you have a nice view of Konya but if you come here it is mainly to enjoy the very relaxed atmosphere that prevails there. This is probably the only place in Konya where we met young couples sitting side by side in the grass. At the top of the hill is also a very beautiful mosque that houses a mausoleum of the Seljuq dynasty.'),
(3, 'Stroll in the Kultur park at night', 'https://www.novo-monde.com/app/uploads/2019/06/kultur-park-768x567.jpg', 'Kultur Park is a small green space just behind Alaaddin Hill. Nice during the day, it was especially at nightfall that we found it the most charming. The view of the Haciveyiszade Mosque from the illuminated fountain is very pretty. Certainly the coloured neon lights are a bit kitschy, but the show is nice. When the muezzins start making the call to prayer the atmosphere is even more incredible.'),
(4, 'Médersa Ince Minareli – The sculpture and wood museum in Konya', 'https://www.novo-monde.com/app/uploads/2019/06/musee-sculpture-768x577.jpg', 'I admit that in principle a sculpture and wood museum is not necessarily the first thing I would go to. However, I recommend it more than highly! Why? So on the one hand the sculptures are magnificent but above all: the building is just incredible!!!!! Built in 663 this building is simply unique and worth a visit on its own!\r\n\r\nAdmission fee: 6 TL (less than 1 euro)'),
(5, 'Visit the Atatürk House', '', 'As much as we enjoyed our visit to the Atatürk Museum in Izmir, so much so in Konya we found that this visit was of relatively little interest... The museum is not really well done and the explanations are poor. Atatürk has never lived in Konya, but he has been there 13 times. The museum mentions his visits and cites some of the speeches he made during his time here. Afterwards, the visit is free, so there\'s no harm in taking a look, but don\'t expect a crazy museum. 😉'),
(6, 'Sircali Madrasa', 'https://www.novo-monde.com/app/uploads/2019/06/ecole-islam-768x549.jpg', 'This is an old open-air \"school\" for the study of Islam that was built in 1242. This place is best known for its Iwan (the architectural element with a vaulted room overlooking a rectangular facade). Decorated with numerous mosaics, the building is still relatively well preserved (if its age is taken into account). This is not a museum, but the place is open and you can enter to admire the architecture!'),
(7, 'Stroll in the Bedesten Bazaar', 'https://www.novo-monde.com/app/uploads/2019/06/bazaar-konya-1600x1167.jpg', 'The Bazaars are often quite unique places in Turkey. The one in Istanbul is the best known, but it is also by far the most popular tourist destination. In Konya, it\'s a total contrast! 40 streets, more than 2500 shops and absolutely 100% local.'),
(8, 'Visit the most beautiful mosques in Konya', 'https://www.novo-monde.com/app/uploads/2019/06/konya-nuit-768x573.jpg', 'According to statistics Konya is the city in Turkey with the most mosques. The exact number varies according to the reports, but there are apparently more than 3000!!!!!\n\nNeedless to say, we have by far not seen them all, but if we had to make a list of mosques that are worth a look and that are within walking distance from the centre then our list would look like this:\n\nAlaeddin mosque\nKapu (or Kapi) mosque\nAziziye mosque\nSelimiye mosque\nSerafeddin mosque\nHaciveyiszade mosque'),
(9, 'Attend a Turkish dance demonstration', '', 'Konya is the place where the order of whirling dervishes was founded, so it would be a real shame to come by here and not see a demonstration! But I will talk about it in more detail in the next paragraph!'),
(10, 'Konya\'s whirling dervishes', 'https://www.novo-monde.com/app/uploads/2019/06/derviche-768x725.jpg', 'You have probably already seen pictures of these men dancing as they turn while wearing large white dresses. But do you know why they do that? Personally, I admit that I had no idea before I came to Konya! I thought quite naively that it was a traditional Turkish dance that was done for tourists. But in reality, the whirling dervishes are a whole part of the history of Sufism, a spiritual movement dating back to the 8th century and which is part of the Muslim religion.\r\n\r\nIt was during the Ottoman Empire that Jalal al-Din Rumi founded the Mevlevi order in Konya. Over the years, this dance has spread to Egypt and the Balkans.\r\n\r\nIn Turkey, the history of the dervishes is a little peculiar, because when Atatürk declared the country secular in 1925 the samas (the name given to the dervishes\' dances) were banned. It is only since the 1950s that they have been authorized again.\r\n\r\nThe idea of this dance? The dancers make turns on themselves by going faster and faster under the guidance of the shaik (spiritual master), accompanied by traditional instruments and songs/prayers. The objective of this dance is to reach a form of trance and thus get closer to God.\r\n\r\nThere are currently demonstrations for tourists in Istanbul, but Konya still has the strongest culture.'),
(11, 'Getting around Konya', 'https://www.novo-monde.com/app/uploads/2019/06/dolmus-konya-738x1024.jpg', 'In Konya there are mainly 3 ways to get around:\r\n\r\nBy tram: 2 lines cross the city\r\nBy dolmus and bus: countless buses and minibuses criss-cross the city.\r\non foot! By far the best way to explore the centre! Some days we travelled nearly 20km in the city alone 😉\r\nThe tram we used it only to come to the centre from the bus station which is quite a bit outside the city. It is by far the cheapest way to reach Konya\'s centre. The trip costs 3 TL.\r\n\r\nGood to know: to pay for your trip you can either pay by buying a transport card that you can recharge or pay directly with a contactless credit card. To pay with the credit card, simply place it on the terminal to unlock the security gate... It\'s really very convenient (especially if you arrive in the evening and the ticket offices are already closed).\r\n\r\nFor large buses it is the same system: transport card or contactless credit card.\r\n\r\nIn dolmus (minibus), payment is made directly in cash to the driver.'),
(12, 'Where to stay in Konya?', '', 'Before arriving in Konya we thought we were going to book a hotel because we knew we were going to arrive in the evening. When we went to the reservation site we were surprised to see that the prices of accommodation are really cheap compared to the rest of Turkey! In the end we decided to stay at the Nun Hotel, an ok hotel that had the advantage of being quite well placed. We paid 109 TL (about 16€) for a double room and breakfast buffet included... But to be fair, this hotel was nothing special... It looked much nicer on the pictures than in real life.... haha\n\nYou will really have no trouble finding something for every budget. We admit it, we even hesitated to go for the Hilton which was at 25€. 🙂 But I think the prices were particularly low during our visit because of Ramadan... It seems that this really corresponds to the low tourist season for the city.But if I had to give you any advice, it would probably be to take a hotel that is within walking distance of Mevlana or Alaaddin Square. Many beautiful hotels are located near the bus station or the Japanese garden, but it is actually really far from the main attractions of the city (and knowing which bus number to take is and will always remain a great mystery for us).');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `yorumlar`
--

CREATE TABLE `yorumlar` (
  `yorum_id` int(11) NOT NULL,
  `mekan_id` int(11) NOT NULL,
  `kullanici_id` int(11) NOT NULL,
  `yorum_metni` text NOT NULL,
  `tarih` datetime DEFAULT current_timestamp(),
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `yorumlar`
--

INSERT INTO `yorumlar` (`yorum_id`, `mekan_id`, `kullanici_id`, `yorum_metni`, `tarih`, `status`) VALUES
(14, 7, 1, 'merhaba', '2025-05-22 13:03:56', 'approved'),
(15, 7, 1, 'güzel mekan', '2025-06-01 18:21:39', 'approved'),
(16, 7, 1, 'eh işte', '2025-06-01 20:11:56', 'approved'),
(17, 1, 1, 'güzel avm', '2025-06-04 13:38:50', 'approved');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `yorum_yanitlari`
--

CREATE TABLE `yorum_yanitlari` (
  `yanit_id` int(11) NOT NULL,
  `yorum_id` int(11) NOT NULL,
  `kullanici_id` int(11) NOT NULL,
  `yanit_metni` text NOT NULL,
  `tarih` datetime DEFAULT current_timestamp(),
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `yorum_yanitlari`
--

INSERT INTO `yorum_yanitlari` (`yanit_id`, `yorum_id`, `kullanici_id`, `yanit_metni`, `tarih`, `status`) VALUES
(11, 16, 1, 'aynen', '2025-06-01 20:12:45', 'approved'),
(12, 16, 1, 'aynen', '2025-06-05 20:41:32', 'approved');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `cuisine`
--
ALTER TABLE `cuisine`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `kategoriler`
--
ALTER TABLE `kategoriler`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `kullanicilar`
--
ALTER TABLE `kullanicilar`
  ADD PRIMARY KEY (`kullanici_id`),
  ADD UNIQUE KEY `kullanici_adi` (`kullanici_adi`,`e_posta`);

--
-- Tablo için indeksler `mekanlar`
--
ALTER TABLE `mekanlar`
  ADD PRIMARY KEY (`mekan_id`);

--
-- Tablo için indeksler `things to do`
--
ALTER TABLE `things to do`
  ADD PRIMARY KEY (`par`);

--
-- Tablo için indeksler `yorumlar`
--
ALTER TABLE `yorumlar`
  ADD PRIMARY KEY (`yorum_id`),
  ADD KEY `idx_mekan_tarih` (`mekan_id`,`tarih`),
  ADD KEY `idx_kullanici_tarih` (`kullanici_id`,`tarih`);

--
-- Tablo için indeksler `yorum_yanitlari`
--
ALTER TABLE `yorum_yanitlari`
  ADD PRIMARY KEY (`yanit_id`),
  ADD KEY `idx_yorum_tarih` (`yorum_id`,`tarih`),
  ADD KEY `idx_kullanici_tarih` (`kullanici_id`,`tarih`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `cuisine`
--
ALTER TABLE `cuisine`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Tablo için AUTO_INCREMENT değeri `kategoriler`
--
ALTER TABLE `kategoriler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `kullanicilar`
--
ALTER TABLE `kullanicilar`
  MODIFY `kullanici_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Tablo için AUTO_INCREMENT değeri `mekanlar`
--
ALTER TABLE `mekanlar`
  MODIFY `mekan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- Tablo için AUTO_INCREMENT değeri `things to do`
--
ALTER TABLE `things to do`
  MODIFY `par` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Tablo için AUTO_INCREMENT değeri `yorumlar`
--
ALTER TABLE `yorumlar`
  MODIFY `yorum_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Tablo için AUTO_INCREMENT değeri `yorum_yanitlari`
--
ALTER TABLE `yorum_yanitlari`
  MODIFY `yanit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `yorumlar`
--
ALTER TABLE `yorumlar`
  ADD CONSTRAINT `yorumlar_ibfk_1` FOREIGN KEY (`mekan_id`) REFERENCES `mekanlar` (`mekan_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `yorumlar_ibfk_2` FOREIGN KEY (`kullanici_id`) REFERENCES `kullanicilar` (`kullanici_id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `yorum_yanitlari`
--
ALTER TABLE `yorum_yanitlari`
  ADD CONSTRAINT `yorum_yanitlari_ibfk_1` FOREIGN KEY (`yorum_id`) REFERENCES `yorumlar` (`yorum_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `yorum_yanitlari_ibfk_2` FOREIGN KEY (`kullanici_id`) REFERENCES `kullanicilar` (`kullanici_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
