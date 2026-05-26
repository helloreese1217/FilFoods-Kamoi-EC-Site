-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- ホスト: 127.0.0.1
-- 生成日時: 2026-01-31 06:33:21
-- サーバのバージョン： 10.4.32-MariaDB
-- PHP のバージョン: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- データベース: `filfoodskamoi_db`
--

-- --------------------------------------------------------

--
-- テーブルの構造 `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_price` int(11) NOT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_price`, `status`, `created_at`) VALUES
(12, 5, 1500, 'pending', '2026-01-24 00:36:24'),
(13, 6, 870, 'pending', '2026-01-26 13:53:22'),
(14, 6, 2980, 'pending', '2026-01-26 14:58:40'),
(15, 6, 2180, 'pending', '2026-01-27 01:28:12'),
(16, 6, 290, 'pending', '2026-01-27 01:47:52'),
(17, 6, 380, 'pending', '2026-01-27 01:48:00'),
(18, 6, 290, 'pending', '2026-01-27 01:49:46'),
(19, 6, 2570, 'pending', '2026-01-28 22:48:10'),
(20, 6, 2390, 'pending', '2026-01-29 01:28:54'),
(21, 6, 1658, 'pending', '2026-01-29 01:53:55');

-- --------------------------------------------------------

--
-- テーブルの構造 `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(14, 12, 23, 5, 300),
(15, 13, 3, 3, 290),
(16, 14, 10, 4, 120),
(17, 14, 95, 5, 500),
(18, 15, 26, 6, 280),
(19, 15, 95, 1, 500),
(20, 16, 1, 1, 290),
(21, 17, 2, 1, 380),
(22, 18, 1, 1, 290),
(23, 19, 2, 6, 380),
(24, 19, 3, 1, 290),
(25, 20, 2, 4, 380),
(26, 20, 3, 3, 290),
(27, 21, 2, 3, 380),
(28, 21, 47, 2, 259);

-- --------------------------------------------------------

--
-- テーブルの構造 `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` int(11) NOT NULL COMMENT '管理番号',
  `name` varchar(200) NOT NULL COMMENT '商品名',
  `name_jp` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `description_jp` text DEFAULT NULL,
  `price` int(11) NOT NULL COMMENT '価格',
  `image` varchar(100) NOT NULL COMMENT '画像ファイル名',
  `category` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `products`
--

INSERT INTO `products` (`id`, `name`, `name_jp`, `description`, `description_jp`, `price`, `image`, `category`) VALUES
(1, 'Pork King Chicharon Balat Regular', 'ポークキング チチャロン（レギュラー）', 'Crunchy deep-fried pork rinds, a classic Filipino snack.', 'カリカリに揚げた豚皮のスナック。フィリピンの定番おやつです。', 290, '1.jpg', 'snacks and chips '),
(3, 'Pork King Chicharon Balat Hot & Vinegar', 'ポークキング チチャロン（ホット＆ビネガー）', 'Fried pork rinds with a sour and spicy vinegar flavor.', '酸味と辛味が効いたビネガー風味の揚げ豚皮。', 290, '3.jpg', 'snacks and chips'),
(4, 'Stick-O', 'スティックオー（チョコ）', 'Crispy wafer sticks with rich chocolate filling.', '濃厚なチョコクリームが入ったサクサクのウエハーススティック。', 1200, '4.jpg', 'snacks and chips'),
(5, 'Stick-O Ube', 'スティックオー（ウベ）', 'Wafer sticks filled with sweet purple yam (Ube) cream.', '甘い紫芋（ウベ）クリームが入ったウエハーススティック。', 1200, '5.jpg', 'snacks and chips'),
(6, 'Tortillos', 'トルティーリョ（バーベキュー）', 'Rolled corn chips with a savory barbecue flavor.', 'バーベキュー風味のロール型コーンチップス。', 250, '6.jpg', 'snacks and chips'),
(7, 'Nestle Chuckie', 'ネスレ チャッキー', 'Creamy chocolate milk drink popular with kids.', '子供に大人気のクリーミーなチョコレートドリンク。', 250, '7.jpg', 'drinks'),
(8, 'Aroy D Jackfruit in Syrup', 'アロイディー ジャックフルーツ（シロップ漬け）', 'Sweet jackfruit pieces preserved in syrup.', '甘いシロップに漬け込んだジャックフルーツの果肉。', 380, '8.jpg', 'canned goods'),
(9, 'Lady\'s Choice Chicken Spread', 'レディーズチョイス チキンスプレッド', 'Savory spread made with real chicken, great for sandwiches.', '鶏肉を使った旨味たっぷりのスプレッド。サンドイッチに最適。', 700, '9.jpg', 'sauce and mixes'),
(10, 'Pancit Kanton', 'パンシットカントン', 'Traditional Filipino flour noodles for stir-fry dishes.', 'フィリピン風焼きそば（パンシット）に使われる中華麺。', 120, '10.jpg', 'rice and noodles'),
(11, 'Tinapang Bangus', 'ティナパン バングス（燻製ミルクフィッシュ）', 'Smoked milkfish, a savory breakfast staple.', 'ミルクフィッシュの燻製。朝食の定番おかずです。', 1800, '11.jpg', 'frozen goods'),
(12, 'Green Mango', 'グリーンマンゴー', 'Unripe mangoes, sour and crunchy, perfect with bagoong.', '酸味と歯ごたえがある未熟マンゴー。バゴオン（塩辛）と合います。', 1300, '12.jpg', 'fresh fruits'),
(13, 'Banana', 'バナナ（サバ種）', 'Cooking bananas used for turon or banana cue.', '調理用バナナ。トゥロンやバナナキューに使われます。', 1500, '13.jpg', 'fresh fruits'),
(14, 'Cassava Cake', 'キャッサバケーキ', 'Sweet and sticky cake made from grated cassava root.', 'すりおろしたキャッサバ芋で作った、甘くてもちもちしたケーキ。', 1000, '14.jpg', 'miscellaneous'),
(16, 'Bituka Fish Cracker', 'ビトゥカ フィッシュクラッカー', 'Fish-flavored crackers shaped like intestines.', '魚の風味が効いた、ユニークな形のクラッカー。', 380, '16.jpg', 'snacks and chips'),
(17, 'Clover Cheese', 'クローバー チップス（チーズ）', 'Corn chips with an intense cheese flavor.', '濃厚なチーズ味が楽しめるコーンチップス。', 248, '17.jpg', 'snacks and chips'),
(18, 'Piattos Cheese', 'ピアトス（チーズ）', 'Thin and crispy potato chips with cheese flavor.', '薄くてパリパリした食感のチーズ味ポテトチップス。', 300, '18.jpg', 'snacks and chips'),
(19, 'Nova Country Cheddar ', 'ノバ（カントリーチェダー）', 'Multigrain snacks with a cheddar cheese taste.', '穀物を使ったヘルシーなチェダーチーズ味のスナック。', 270, '19.jpg', 'snacks and chips'),
(20, 'Dingdong', 'ディンドン（ミックスナッツ）', 'Mixed nuts and snack mix, great for parties.', 'ナッツや豆菓子が入ったミックススナック。おつまみに最適。', 280, '20.jpg', 'snacks and chips'),
(21, 'Boybawang Garlic', 'ボーイバワン（ガーリック）', 'Crunchy corn snacks with a strong garlic kick.', 'ニンニクの風味が強烈な、カリカリのコーンスナック。', 250, '21.jpg', 'snacks and chips'),
(22, 'Nagaraya Original', 'ナガラヤ（オリジナル）', 'Cracker-coated peanuts with a butter flavor.', 'バター風味の衣でコーティングされたピーナッツ菓子。', 410, '22.jpg', 'snacks and chips'),
(23, 'Oishi Cracklings', 'オイシ クラックリング', 'Salt and vinegar flavored vegetarian cracklings.', '塩と酢が効いた、野菜ベースのクラッカー。', 300, '23.jpg', 'snacks and chips'),
(25, 'Skyflakes Regular 10s', 'スカイフレークス（レギュラー）', 'Plain soda crackers, a favorite snack anytime.', 'シンプルな味のソーダクラッカー。小腹が空いた時に。', 480, '25.jpg', 'snacks and chips'),
(26, 'Cheese Ring', 'チーズリング', 'Ring-shaped corn snacks with rich cheese powder.', 'チーズパウダーたっぷりのリング型コーンスナック。', 280, '26.jpg', 'snacks and chips'),
(27, 'Jacobina', 'ハコビナ ビスケット', 'Square, crunchy biscuits, perfect with coffee.', '四角くてサクサクしたビスケット。コーヒーによく合います。', 650, '27.jpg', 'snacks and chips'),
(28, 'JJ Hello', 'JJ ハロー（チョコビスケット）', 'Chocolate coated biscuits.', 'チョコレートでコーティングされた一口サイズのビスケット。', 650, '28.jpg', 'snacks and chips'),
(29, 'Cloud 9', 'クラウド9', 'Chewy chocolate bar with caramel and peanuts.', 'キャラメルとピーナッツが入った噛み応えのあるチョコバー。', 110, '29.jpg', 'snacks and chips'),
(30, 'Curly Tops', 'カーリートップス', 'Rich milk chocolate candies in signature cups.', 'カップに入った濃厚なミルクチョコレートキャンディ。', 380, '30.jpg', 'snacks and chips'),
(31, 'Graham New', 'グラハムクラッカー', 'Sweet whole wheat crackers used for desserts.', 'デザート作りに欠かせない全粒粉の甘いクラッカー。', 500, '31.jpg', 'snacks and chips'),
(33, 'Fudgee Bar Choco', 'ファッジーバー（チョコ）', 'Soft cake bar with a rich chocolate filling.', '中にチョコクリームが入ったしっとりしたケーキバー。', 1500, '33.jpg', 'snacks and chips'),
(35, 'Cebu Dried Mango', 'セブ ドライマンゴー', 'World-famous dried mangoes from Cebu.', '世界的に有名なセブ島産のドライマンゴー。', 640, '35.jpg', 'snacks and chips'),
(36, 'Chickboy Fish Crackers', 'チックボーイ（フィッシュクラッカー）', 'Garlic flavored fish crackers.', 'ガーリック風味の魚味クラッカー。', 280, '36.jpg', 'snacks and chips'),
(37, 'Hunt\'s　Spaghetti Sauce', 'ハンツ スパゲッティソース', 'Sweet style spaghetti sauce loved by Filipinos.', 'フィリピン人が大好きな甘めのスパゲッティソース。', 310, '37.jpg', 'sauce and mixes'),
(39, 'UFC Banana Ketchup', 'UFC バナナケチャップ', 'Sweet ketchup made from bananas, essential for fried food.', 'バナナから作った甘いケチャップ。揚げ物に必須。', 420, '39.jpg', 'sauce and mixes'),
(40, 'Clara Ole Sweet Sauce', 'クララオレ スイートソース', 'Sweet sauce ideal for Filipino style spaghetti.', 'フィリピン風スパゲッティに最適な甘いソース。', 350, '40.jpg', 'sauce and mixes'),
(41, 'Datu Puti Regular 1L', 'ダトゥプティ 酢（1L）', 'Cane vinegar for cooking and dipping sauces.', '料理やつけダレに使うサトウキビのお酢。', 450, '41.jpg', 'sauce and mixes'),
(42, 'Marcapina Soysauce 1L', 'マルカピーニャ 醤油（1L）', 'Traditional soy sauce with a distinct salty flavor.', '独特の塩気がある伝統的な醤油。', 500, '42.jpg', 'sauce and mixes'),
(43, 'Maggi Savor Classic', 'マギー セイバー（クラシック）', 'Liquid seasoning to enhance the flavor of any dish.', '料理の味を引き立てる液体調味料。', 450, '43.jpg', 'sauce and mixes'),
(44, 'JB Lingayen', 'JB リンガエン（バゴオン）', 'Fermented fish sauce (Bagoong) from Lingayen.', 'リンガエン名産の魚の塩辛（バゴオン）。', 400, '44.jpg', 'sauce and mixes'),
(45, 'Magic Sarap 50g', 'マジックサラップ（50g）', 'All-in-one seasoning granules.', 'これ一つで味が決まる万能調味料。', 220, '45.jpg', 'sauce and mixes'),
(47, 'Knorr Chicken Cube', 'クノール チキンキューブ', 'Chicken bouillon cubes for soups and stews.', 'スープや煮込み料理に使うチキンブイヨンキューブ。', 259, '47.jpg', 'sauce and mixes'),
(50, 'Tang ', 'タング（粉末ジュース）', 'Powdered fruit drink mix.', '水に溶かして飲む粉末フルーツジュース。', 100, '50.jpg', 'sauce and mixes'),
(51, 'Mang Tomas', 'マン・トーマス（オールパーパスソース）', 'Savory sauce for lechon and fried dishes.', 'レチョンや揚げ物に合う万能ソース。', 650, '51.jpg', 'canned goods'),
(52, 'Tas Coconut Milk', 'TAS ココナッツミルク', 'Rich coconut milk for curries and desserts.', 'カレーやデザートに使える濃厚なココナッツミルク。', 280, '52.jpg', 'canned goods'),
(53, 'Tas Young Coco', 'TAS ヤングココナッツジュース', 'Refreshing juice with young coconut bits.', '果肉が入った爽やかなココナッツジュース。', 480, '53.jpg', 'canned goods'),
(54, 'Argentina Corned Beef', 'アルゼンチン コーンビーフ', 'Popular corned beef brand in the Philippines.', 'フィリピンで人気のあるコーンビーフ。', 650, '54.jpg', 'canned goods'),
(55, 'PureFoods Corned Tuna', 'ピュアフーズ コーンツナ', 'Tuna flakes with corn kernels.', 'コーンが入ったツナフレーク。', 270, '55.jpg', 'canned goods'),
(56, 'Sanmar Corned Tuna', 'サンマリノ コーンツナ', 'Healthy tuna with corn.', 'コーン入りのヘルシーなツナ缶。', 270, '56.jpg', 'canned goods'),
(57, 'Century Tuna', 'センチュリーツナ', 'Classic canned tuna, versatile for many dishes.', '定番のツナ缶。様々な料理に使えます。', 290, '57.jpg', 'canned goods'),
(58, '555 Tuna', '555 ツナ', 'Affordable and tasty canned tuna.', '手頃で美味しいツナ缶。', 180, '58.jpg', 'canned goods'),
(60, 'Angel', 'エンジェル（エバミルク）', 'Evaporated milk for cooking and desserts.', '料理やデザートに使う無糖練乳（エバミルク）。', 480, '60.jpg', 'canned goods'),
(61, 'Alaska', 'アラスカ（エバミルク）', 'Creamy evaporated milk.', 'クリーミーなエバミルク。', 480, '61.jpg', 'canned goods'),
(62, 'Nestle Cream Box', 'ネスレ クリーム', 'Thick cream for fruit salads and desserts.', 'フルーツサラダやデザートに使う濃厚なクリーム。', 750, '62.jpg', 'canned goods'),
(63, 'Florence Nata', 'フローレンス ナタデココ', 'Chewy coconut jelly cubes in syrup.', 'シロップ漬けのナタデココ。', 380, '63.jpg', 'canned goods'),
(64, 'Mekeni Fishball 850', 'フィッシュボール', 'Street food staple made from fish paste.', '魚のすり身で作った屋台の定番フード。', 850, '64.jpg', 'frozen foods'),
(65, 'Mekeni Hotdog', 'メケニ ホットドッグ', 'Juicy red hotdogs, a breakfast favorite.', '朝食に人気のジューシーな赤いホットドッグ。', 1380, '65.jpg', 'frozen foods'),
(66, 'Daing Bangus', 'ダイン バングス（開き）', 'Marinated and dried milkfish.', '味付けして干したミルクフィッシュの開き。', 1500, '66.jpg', 'frozen foods'),
(69, 'Skinless Longganisa', 'スキンレス ロンガニーサ', 'Filipino style skinless sweet sausages.', '皮なしの甘いフィリピン風ソーセージ。', 1080, '69.jpg', 'frozen foods'),
(70, 'Bopis Set', 'ボピスセット', 'Spicy dish made from minced pork lungs and heart.', '豚の肺やハツを細かく刻んで辛く味付けした料理。', 1100, '70.jpg', 'frozen foods'),
(84, 'Tiparos', 'ティパロス（パティス）', 'Fish sauce (Patis) for seasoning soups.', 'スープの味付けに使う魚醤（パティス）。', 450, '84.jpg', 'sauce and mixes'),
(85, 'Knorr Original Sinigang', 'クノール シニガンの素（オリジナル）', 'Sour soup base mix for Sinigang.', '酸味のあるスープ「シニガン」の素。', 185, '85.jpg', 'sauce and mixes'),
(86, 'Ligo Sardines Regular', 'リゴ サーディン（トマトソース）', 'Sardines in tomato sauce.', 'トマトソース漬けのイワシ缶。', 180, '86.jpg', 'canned goods'),
(87, 'Del Monte Pineapple Juice 240ml', 'デルモンテ パイナップルジュース', '100% pineapple juice.', '100%パイナップルジュース。', 220, '87.jpg', 'drinks'),
(88, 'Buko Juice', 'ブコジュース（ココナッツ水）', 'Natural coconut water.', '天然のココナッツウォーター。', 160, '88.jpg', 'drinks'),
(89, 'Chippy', 'チッピー', 'Corn chips with a distinct crunch.', '独特の歯ごたえがあるコーンチップス。', 270, '89.jpg', 'snack & chips'),
(90, 'Fiesta Fruit Cat', 'フィエスタ フルーツカクテル', 'Mixed fruits in syrup for desserts.', 'デザート用のフルーツカクテル缶詰。', 700, '90.jpg', 'canned goods'),
(92, 'Mr. Gulaman Buko Pandan', 'ミスターグラマン（ブコパンダン）', 'Jelly powder with coconut and pandan flavor.', 'ココナッツとパンダン風味のゼリーの素。', 150, '92.jpg', 'sauce and mixes'),
(94, 'Super Suwan Q ', 'スーパー スワン Q', 'Flour stick noodles for pancit.', 'パンシット（焼きそば）用の小麦麺。', 300, '94.jpg', 'sauce and mixes'),
(95, 'Pinakurat', 'ピナクラット（激辛酢）', 'Spiced coconut vinegar, very hot.', '香辛料が入った激辛のココナッツ酢。', 500, '95.jpg', 'sauce and mixes'),
(96, 'Cheese Whiz', 'チーズウィズ', 'Cheese spread ideal for bread or dips.', 'パンやディップに最適なチーズスプレッド。', 750, '96.jpg\r\n', 'sauce and mixes'),
(104, 'Tiffany Chinese Noodle', 'ティファニー チャイニーズヌードル', 'Chinese-style flour noodles, perfect for various stir-fry dishes.', '炒め料理に最適な中華麺です。', 550, '104.jpg', 'rice and noodles'),
(105, 'Tiffany Luglug 250g', 'ティファニー ルグルグ (250g)', 'Cornstarch noodles specifically for making Filipino Luglug.', 'フィリピン料理「ルグルグ」に使われるコーンスターチ麺です。', 410, '105.jpg', 'rice and noodles'),
(106, 'Tiffany Bihon 250g', 'ティファニー ビホン (250g)', 'Traditional thin rice noodles for Pancit Bihon.', 'パンシット・ビホンに使われる伝統的な細い米麺です。', 380, '106.jpg', 'rice and noodles'),
(107, 'Hobe Palabok ', 'ホベ パラボク', 'Rice noodles for the classic Filipino Palabok dish.', 'フィリピンの定番料理「パラボク」用の米麺です。', 410, '107.jpg', 'rice and noodles'),
(112, 'Rice 10kg', 'お米 (10kg)', 'High-quality rice in a 10kg pack, a household staple.', '家庭の必需品、10kg入りの高品質なお米です。', 7000, '112.jpg', 'rice and noodles'),
(113, 'Monggo 900g', 'モンゴ豆 (900g)', 'Whole mung beans, used for savory stews or sweet desserts.', '煮込み料理やデザートに使われる緑豆（モンゴ豆）です。', 650, '113.jpg', 'rice and noodles'),
(114, 'Buto ng Baboy', '豚の骨 (スペアリブ用)', 'Pork bones (Buto-buto) ideal for Sinigang or Nilaga soups.', 'シニガンやニラガなどのスープ料理に最適な豚の骨付き肉です。', 1000, '115.jpg', 'frozen foods'),
(115, 'Sadia Whole Chicken', 'サディア ホールチキン', 'Frozen whole chicken, suitable for roasting or stewing.', 'ローストや煮込みに最適な冷凍の丸鶏です。', 700, '116.jpg', 'frozen foods'),
(116, 'Daing Bangus Spicy', 'ダイン バングス (スパイシー)', 'Marinated and spicy dried milkfish.', '味付けされたスパイシーなミルクフィッシュ（バングス）の開きです。', 1500, '117.jpg', 'frozen foods');

-- --------------------------------------------------------

--
-- テーブルの構造 `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `address`, `created_at`) VALUES
(5, 'Nigger', 'info@gmail.com', '$2y$10$8Qyc7xn5Mlpt8Ydo9Wt5Tu6t4XLsBL/xQ.DjFYRPYzGLgRNKJUc2.', 'yokohama', '2026-01-20 08:05:17'),
(6, 'ryo koga', '123@gmail.com', '$2y$10$Tb5h7HQ7XroPSKAqI3qikuEetj5hGNjciUimP47.CzsCio9Th6dSu', '123', '2026-01-24 07:50:37');

--
-- ダンプしたテーブルのインデックス
--

--
-- テーブルのインデックス `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- テーブルのインデックス `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- テーブルのインデックス `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- テーブルのインデックス `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- ダンプしたテーブルの AUTO_INCREMENT
--

--
-- テーブルの AUTO_INCREMENT `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- テーブルの AUTO_INCREMENT `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- テーブルの AUTO_INCREMENT `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT '管理番号', AUTO_INCREMENT=117;

--
-- テーブルの AUTO_INCREMENT `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
