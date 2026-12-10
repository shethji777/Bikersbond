-- ===================================================
-- BikersBond Seed Data
-- ===================================================

USE `bikers_bond_db`;

-- ---------------------------------------------------
-- 1. Insert Default Users (Admin & Customer)
-- ---------------------------------------------------
-- Passwords:
-- admin@bikersbond.com -> admin123
-- rider@bikersbond.com -> user123
INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `address`, `city`, `pincode`, `role`) VALUES
(1, 'Administrator', 'admin@bikersbond.com', '$2y$10$9357dp9iae.B4..G27SokOGs3kVdLn0oHwzHFBJMdnOa/Qe4.hpjS', '+91 9876543210', 'BikersBond HQ, Motoring Boulevard', 'Mumbai', '400001', 'admin'),
(2, 'Aryan Sharma', 'rider@bikersbond.com', '$2y$10$VTm0IRIUZTZi8mF1r2Nzxuwf35JOXoVedfzNgsP.RR1sc7Q6GVpuy', '+91 9811223344', 'Flat 402, Apex Heights, Sector 18', 'Pune', '411001', 'customer')
ON DUPLICATE KEY UPDATE `email` = VALUES(`email`);

-- ---------------------------------------------------
-- 2. Insert Categories
-- ---------------------------------------------------
INSERT INTO `categories` (`id`, `category_name`, `slug`, `description`, `image`) VALUES
(1, 'Cruiser', 'cruiser', 'Low-slung, comfortable highway cruisers designed for open roads and long-distance torque.', 'assets/images/ui/cat_cruiser.jpg'),
(2, 'Sports', 'sports', 'Aerodynamic performance superbikes engineered for track speed, corner carving, and adrenaline.', 'assets/images/ui/cat_sports.jpg'),
(3, 'Commuter', 'commuter', 'Reliable, fuel-efficient everyday motorcycles engineered for agile city navigation and low maintenance.', 'assets/images/ui/cat_commuter.jpg'),
(4, 'Adventure', 'adventure', 'Dual-sport all-terrain conquerors built with long-travel suspension for trails and mountain passes.', 'assets/images/ui/cat_adventure.jpg'),
(5, 'Tourer', 'tourer', 'High-displacement grand tourers loaded with aerodynamic windscreens, massive fuel range, and touring ergonomics.', 'assets/images/ui/cat_tourer.jpg')
ON DUPLICATE KEY UPDATE `category_name` = VALUES(`category_name`);

-- ---------------------------------------------------
-- 3. Insert Bikes
-- ---------------------------------------------------
INSERT INTO `bikes` (`id`, `category_id`, `bike_name`, `brand`, `price`, `engine`, `max_power`, `max_torque`, `mileage`, `fuel_capacity`, `transmission`, `brakes`, `color`, `image`, `description`, `stock`, `is_featured`) VALUES
(1, 1, 'Hunter 350 Dapper', 'Royal Enfield', 174655.00, '349.34 cc, Single Cylinder, 4-Stroke Air-Oil Cooled', '20.2 bhp @ 6100 rpm', '27 Nm @ 4000 rpm', '36.2 km/l', '13 Litres', '5-Speed Manual', 'Dual Channel ABS with Disc Brakes', 'Dapper Ash', 'assets/images/bikes/bike_hunter350.jpg', 'The Hunter 350 injects youthful retro-roadster energy into Royal Enfield line-up. Compact, nimble, and loaded with torque for city streets and weekend getaways.', 8, 1),

(2, 2, 'YZF R15 V4 Racing Edition', 'Yamaha', 182000.00, '155.0 cc, Liquid-Cooled 4-Stroke SOHC 4-Valve VVA', '18.4 bhp @ 10000 rpm', '14.2 Nm @ 7500 rpm', '45.0 km/l', '11 Litres', '6-Speed with Assist & Slipper Clutch + Quickshifter', 'Dual Channel ABS', 'Racing Blue', 'assets/images/bikes/bike_r15v4.jpg', 'Yamaha flagship lightweight supersport featuring aerodynamic fairings, bi-functional LED projection headlight, upside-down front forks, and racing track ergonomics.', 6, 1),

(3, 2, 'Ninja 400 KRT Edition', 'Kawasaki', 524000.00, '399.0 cc, Liquid-Cooled Parallel Twin DOHC', '45.0 bhp @ 10000 rpm', '37.0 Nm @ 8000 rpm', '24.5 km/l', '14 Litres', '6-Speed Return with Assist & Slipper Clutch', 'Dual Channel ABS (Petal Discs)', 'Lime Green / Ebony', 'assets/images/bikes/bike_ninja400.jpg', 'High-revving parallel-twin engineering with superbike styling inspired by the Ninja ZX-10R. Phenomenal handling, lightweight trellis frame, and thrilling top-end power.', 4, 1),

(4, 2, '390 Duke Gen-3', 'KTM', 311000.00, '398.7 cc, Single Cylinder Liquid-Cooled DOHC', '45.3 bhp @ 8500 rpm', '39.0 Nm @ 6500 rpm', '28.0 km/l', '15 Litres', '6-Speed with Quickshifter+ & Slipper Clutch', 'Cornering ABS with Supermoto Mode', 'Electronic Orange', 'assets/images/bikes/bike_ktm390.jpg', 'The Corner Rocket reinvented. Featuring launch control, 5-inch TFT display with turn-by-turn navigation, adjustable WP APEX suspension, and aggressive streetfighter styling.', 5, 1),

(5, 1, 'H\'ness CB350 Legacy', 'Honda', 209857.00, '348.36 cc, 4-Stroke SI Engine Air-Cooled', '20.78 bhp @ 5500 rpm', '30.0 Nm @ 3000 rpm', '35.0 km/l', '15 Litres', '5-Speed with Assist & Slipper Clutch', 'Dual Channel ABS with HSTC (Traction Control)', 'Precious Red Metallic', 'assets/images/bikes/bike_cb350.jpg', 'Classic Japanese roadster silhouette fused with modern sophistication. Delivers an authoritative exhaust note, smartphone voice control system, and seamless torque delivery.', 7, 1),

(6, 4, 'G 310 GS Adventure', 'BMW', 330000.00, '313.0 cc, Single-Cylinder Water-Cooled 4-Valve', '34.0 bhp @ 9250 rpm', '28.0 Nm @ 7500 rpm', '30.0 km/l', '11.5 Litres', '6-Speed Synchromesh', 'BMW Motorrad ABS (Disengageable)', 'Cosmic Black 3', 'assets/images/bikes/bike_bmwg310.jpg', 'Engineered to conquer gravel, potholes, and untamed backroads with supreme comfort. Tall windscreen, gold-anodized upside down forks, and legendary GS heritage.', 3, 1),

(7, 5, 'Hayabusa GSX1300R', 'Suzuki', 1690000.00, '1340.0 cc, 4-Stroke Liquid-Cooled In-line 4 DOHC', '190.0 bhp @ 9700 rpm', '150.0 Nm @ 7000 rpm', '18.0 km/l', '20 Litres', '6-Speed Constant Mesh with Bi-directional Quickshifter', 'Brembo Stylema 4-Piston with Motion Track ABS', 'Metallic Thunder Gray', 'assets/images/bikes/bike_hayabusa.jpg', 'The undisputed king of hyper-touring aerodynamics. Suzuki Intelligent Ride System (S.I.R.S.), cruise control, multiple power modes, and unmatched high-speed highway composure.', 2, 0),

(8, 2, 'Apache RR 310 BTO', 'TVS', 272000.00, '312.2 cc, Single Cylinder Liquid Cooled Reverse Inclined DOHC', '34.0 bhp @ 9700 rpm', '27.3 Nm @ 7700 rpm', '33.0 km/l', '11 Litres', '6-Speed Race-Tuned Slipper Clutch', 'Dual Channel ABS (Track / Urban / Rain / Sport modes)', 'Racing Red', 'assets/images/bikes/bike_rr310.jpg', 'Wind-tunnel tested shark-inspired aerodynamics. Features 4 distinct riding modes, vertical race display, Bluetooth connectivity, and track-honed suspension.', 5, 0),

(9, 1, 'X440 Denim Edition', 'Harley-Davidson', 279500.00, '440.0 cc, Single Cylinder Air-Oil Cooled SOHC', '27.0 bhp @ 6000 rpm', '38.0 Nm @ 4000 rpm', '35.0 km/l', '13.5 Litres', '6-Speed with Assist & Slipper Clutch', 'Dual Channel ABS', 'Mustard Denim', 'assets/images/bikes/bike_hdx440.jpg', 'Iconic American muscular styling engineered for Indian roads. Mid-range torque powerhouse with inverted front forks, LED headlamp with signature DRL ring, and deep exhaust rumble.', 6, 1),

(10, 3, 'Splendor Plus XTEC', 'Hero', 79900.00, '97.2 cc, Air-Cooled 4-Stroke Single Cylinder OHC', '7.9 bhp @ 8000 rpm', '8.05 Nm @ 6000 rpm', '65.0 km/l', '9.8 Litres', '4-Speed Constant Mesh', 'Integrated Braking System (IBS)', 'Sparkling Beta Blue', 'assets/images/bikes/bike_splendor.jpg', 'The benchmark of unbeatable economy, durability, and daily utility. Equipped with digital speedometer, Bluetooth call/SMS alerts, and i3S idle stop-start technology.', 12, 0),

(11, 3, 'Pulsar NS200 Dual ABS', 'Bajaj', 149000.00, '199.5 cc, Liquid Cooled Triple Spark 4-Valve FI DTS-i', '24.5 bhp @ 9750 rpm', '18.74 Nm @ 8000 rpm', '36.0 km/l', '12 Litres', '6-Speed Manual', 'Dual Channel ABS with Grimeca Calipers', 'Glossy Ebony Black', 'assets/images/bikes/bike_ns200.jpg', 'Naked streetfighter styling with raw acceleration and perimeter frame rigidity. Inverted front forks and gear position indicator make it the ultimate street machine.', 9, 0),

(12, 1, 'Continental GT 650', 'Royal Enfield', 345000.00, '648.0 cc, Parallel Twin 4-Stroke SOHC Air-Oil Cooled', '47.0 bhp @ 7250 rpm', '52.3 Nm @ 5150 rpm', '25.0 km/l', '12.5 Litres', '6-Speed with Assist & Slipper Clutch', 'Dual Channel ABS (ByBre)', 'British Racing Green', 'assets/images/bikes/bike_gt650.jpg', 'Authentic British cafe racer heritage with sculpted fuel tank, clip-on handlebars, and a twin exhaust rumble that stirs the soul of true motorcycling purists.', 4, 1)
ON DUPLICATE KEY UPDATE `bike_name` = VALUES(`bike_name`);
