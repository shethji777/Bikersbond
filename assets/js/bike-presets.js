/**
 * BikersBond — Motorcycle Presets Library & Auto-Fill System
 * Pre-configured real-world specifications and photos for popular motorcycles.
 */

const BIKE_PRESETS = [
  {
    id: 'jawa42bobber',
    bike_name: 'Jawa 42 Bobber Black Mirror',
    brand: 'Jawa',
    category: 'Cruiser',
    price: 225187.00,
    stock: 5,
    is_featured: 1,
    engine: '334.0 cc, Single Cylinder Liquid-Cooled 4-Stroke DOHC',
    max_power: '29.9 bhp @ 7500 rpm',
    max_torque: '32.74 Nm @ 5500 rpm',
    mileage: '30.5 km/l',
    fuel_capacity: '12.5 Litres',
    transmission: '6-Speed with Assist & Slipper Clutch',
    brakes: 'Dual Channel Continental ABS (280mm Front / 240mm Rear)',
    color: 'Black Mirror / Mystic Copper',
    image: 'assets/images/bikes/bike_jawa42bobber.jpg',
    description: 'Unapologetic retro factory-custom bobber attitude. Features a single floating leather saddle with 2-step adjustability, muscular fuel tank with knee grips, slash-cut twin exhausts, and throatier low-rpm exhaust note.'
  },
  {
    id: 'himalayan450',
    bike_name: 'Himalayan 450 Sherpa',
    brand: 'Royal Enfield',
    category: 'Adventure',
    price: 285000.00,
    stock: 6,
    is_featured: 1,
    engine: '451.65 cc, Single Cylinder Liquid-Cooled DOHC 4-Valve',
    max_power: '40.02 bhp @ 8000 rpm',
    max_torque: '40.0 Nm @ 5500 rpm',
    mileage: '30.0 km/l',
    fuel_capacity: '17 Litres',
    transmission: '6-Speed with Assist & Slipper Clutch',
    brakes: 'Switchable Dual Channel ABS with ByBre Calipers',
    color: 'Kamet White',
    image: 'assets/images/bikes/bike_himalayan450.jpg',
    description: 'Engineered from a blank sheet to conquer high-altitude passes, rocky riverbeds, and unpaved terrain. Features Showa USD suspension, full-color TFT display with turn-by-turn navigation, and ride-by-wire throttle modes.'
  },
  {
    id: 'mt15v2',
    bike_name: 'MT-15 V2 Deluxe',
    brand: 'Yamaha',
    category: 'Sports',
    price: 168200.00,
    stock: 8,
    is_featured: 1,
    engine: '155.0 cc, Liquid-Cooled 4-Stroke SOHC 4-Valve VVA',
    max_power: '18.4 bhp @ 10000 rpm',
    max_torque: '14.1 Nm @ 7500 rpm',
    mileage: '47.9 km/l',
    fuel_capacity: '10 Litres',
    transmission: '6-Speed Manual with Assist & Slipper Clutch',
    brakes: 'Dual Channel ABS (282mm Front / 220mm Rear Disc)',
    color: 'Cyber Green / Metallic Black',
    image: 'assets/images/bikes/bike_mt15.jpg',
    description: 'The Dark Warrior of urban streetfighters. Built with a rigid Deltabox frame, inverted 37mm front telescopic forks, aluminum swingarm, and high-revving Variable Valve Actuation (VVA) for lightning-fast acceleration.'
  },
  {
    id: 'classic350',
    bike_name: 'Classic 350 Reborn',
    brand: 'Royal Enfield',
    category: 'Cruiser',
    price: 193080.00,
    stock: 7,
    is_featured: 1,
    engine: '349.0 cc, Single Cylinder Air-Oil Cooled 4-Stroke J-Series',
    max_power: '20.2 bhp @ 6100 rpm',
    max_torque: '27.0 Nm @ 4000 rpm',
    mileage: '37.0 km/l',
    fuel_capacity: '13 Litres',
    transmission: '5-Speed Constant Mesh',
    brakes: 'Dual Channel ABS with Twin Piston Floating Calipers',
    color: 'Halcyon Black / Chrome Bronze',
    image: 'assets/images/bikes/bike_classic350.jpg',
    description: 'Timeless post-war British roadster styling re-engineered on the ultra-refined J-platform. Features the signature authoritative exhaust thump, teardrop tank, plush touring seats, and effortless low-end highway cruising torque.'
  },
  {
    id: 'zx10r',
    bike_name: 'Ninja ZX-10R Superbike',
    brand: 'Kawasaki',
    category: 'Sports',
    price: 1631000.00,
    stock: 2,
    is_featured: 1,
    engine: '998.0 cc, Liquid-Cooled 4-Stroke In-Line Four DOHC 16-Valve',
    max_power: '200.2 bhp @ 13200 rpm (213 bhp with RAM Air)',
    max_torque: '114.9 Nm @ 11400 rpm',
    mileage: '15.0 km/l',
    fuel_capacity: '17 Litres',
    transmission: '6-Speed Return with KQS (Bi-Directional Quickshifter)',
    brakes: 'Dual 330mm Brembo Stylema Monobloc Calipers with KIBS ABS',
    color: 'Lime Green / Ebony (KRT Edition)',
    image: 'assets/images/bikes/bike_zx10r.jpg',
    description: 'Six-time WorldSBK championship champion pedigree. Integrated aerodynamic fairing winglets, electronic cruise control, 4.3-inch TFT instrumentation with Bluetooth connectivity, Showa Balance Free forks, and track-dominating speed.'
  },
  {
    id: 's1000rr',
    bike_name: 'S 1000 RR M Sport',
    brand: 'BMW',
    category: 'Sports',
    price: 2075000.00,
    stock: 3,
    is_featured: 1,
    engine: '999.0 cc, Water/Oil-Cooled 4-Cylinder 4-Stroke with ShiftCam',
    max_power: '206.5 bhp @ 13750 rpm',
    max_torque: '113.0 Nm @ 11000 rpm',
    mileage: '15.6 km/l',
    fuel_capacity: '16.5 Litres',
    transmission: '6-Speed Synchromesh with Shift Assistant Pro',
    brakes: 'BMW Motorrad Race ABS with Slide Control',
    color: 'Lightwhite / M Motorsport Racing Tricolour',
    image: 'assets/images/bikes/bike_s1000rr.jpg',
    description: 'The superbike apex predator. Equipped with downforce-generating M carbon winglets, ShiftCam variable valve timing, Dynamic Traction Control (DTC), wheelie control, and breathtaking 0-100 km/h acceleration under 3.1 seconds.'
  },
  {
    id: 'speed400',
    bike_name: 'Speed 400 Roadster',
    brand: 'Triumph',
    category: 'Cruiser',
    price: 233000.00,
    stock: 5,
    is_featured: 1,
    engine: '398.15 cc, Liquid-Cooled 4-Valve DOHC Single Cylinder TR-Series',
    max_power: '39.5 bhp @ 8000 rpm',
    max_torque: '37.5 Nm @ 6500 rpm',
    mileage: '30.0 km/l',
    fuel_capacity: '13 Litres',
    transmission: '6-Speed with Torque-Assist Slipper Clutch',
    brakes: 'Bosch Dual Channel ABS with Switchable Traction Control',
    color: 'Carnival Red / Phantom Black',
    image: 'assets/images/bikes/bike_speed400.jpg',
    description: 'Authentic modern classic roadster DNA built with premium British finish and engineering. Gold anodized upside-down front forks, stainless exhaust silencer, analogue-LCD hybrid dash, and responsive high-torque TR engine performance.'
  },
  {
    id: 'hunter350',
    bike_name: 'Hunter 350 Dapper',
    brand: 'Royal Enfield',
    category: 'Cruiser',
    price: 174655.00,
    stock: 8,
    is_featured: 1,
    engine: '349.34 cc, Single Cylinder, 4-Stroke Air-Oil Cooled',
    max_power: '20.2 bhp @ 6100 rpm',
    max_torque: '27.0 Nm @ 4000 rpm',
    mileage: '36.2 km/l',
    fuel_capacity: '13 Litres',
    transmission: '5-Speed Manual',
    brakes: 'Dual Channel ABS with Disc Brakes',
    color: 'Dapper Ash',
    image: 'assets/images/bikes/bike_hunter350.jpg',
    description: 'Youthful retro-roadster energy into the Royal Enfield stable. Compact wheelbase, nimble geometry, cast alloy wheels with tubeless tires, and punchy low-end torque for city streets and spontaneous weekend escapes.'
  },
  {
    id: 'r15v4',
    bike_name: 'YZF R15 V4 Racing Edition',
    brand: 'Yamaha',
    category: 'Sports',
    price: 182000.00,
    stock: 6,
    is_featured: 1,
    engine: '155.0 cc, Liquid-Cooled 4-Stroke SOHC 4-Valve VVA',
    max_power: '18.4 bhp @ 10000 rpm',
    max_torque: '14.2 Nm @ 7500 rpm',
    mileage: '45.0 km/l',
    fuel_capacity: '11 Litres',
    transmission: '6-Speed with Assist & Slipper Clutch + Quickshifter',
    brakes: 'Dual Channel ABS (282mm Front / 220mm Rear)',
    color: 'Racing Blue',
    image: 'assets/images/bikes/bike_r15v4.jpg',
    description: 'Yamaha flagship lightweight supersport featuring aerodynamic M1-inspired fairings, bi-functional Class-D LED projection headlight, golden upside-down front forks, traction control system, and racing track ergonomics.'
  },
  {
    id: 'ninja400',
    bike_name: 'Ninja 400 KRT Edition',
    brand: 'Kawasaki',
    category: 'Sports',
    price: 524000.00,
    stock: 4,
    is_featured: 1,
    engine: '399.0 cc, Liquid-Cooled Parallel Twin DOHC',
    max_power: '45.0 bhp @ 10000 rpm',
    max_torque: '37.0 Nm @ 8000 rpm',
    mileage: '24.5 km/l',
    fuel_capacity: '14 Litres',
    transmission: '6-Speed Return with Assist & Slipper Clutch',
    brakes: 'Dual Channel ABS (Petal Discs with Nissin Calipers)',
    color: 'Lime Green / Ebony',
    image: 'assets/images/bikes/bike_ninja400.jpg',
    description: 'High-revving parallel-twin engineering with superbike styling inspired by the Ninja ZX-10R. Phenomenal corner carving, lightweight trellis chassis, comfortable clip-on handlebars, and thrilling top-end power.'
  },
  {
    id: 'ktm390',
    bike_name: '390 Duke Gen-3',
    brand: 'KTM',
    category: 'Sports',
    price: 311000.00,
    stock: 5,
    is_featured: 1,
    engine: '398.7 cc, Single Cylinder Liquid-Cooled DOHC',
    max_power: '45.3 bhp @ 8500 rpm',
    max_torque: '39.0 Nm @ 6500 rpm',
    mileage: '28.0 km/l',
    fuel_capacity: '15 Litres',
    transmission: '6-Speed with Quickshifter+ & Slipper Clutch',
    brakes: 'Cornering ABS with Supermoto Mode',
    color: 'Electronic Orange',
    image: 'assets/images/bikes/bike_ktm390.jpg',
    description: 'The Corner Rocket reinvented. Featuring launch control, 5-inch bonded glass TFT display with turn-by-turn navigation, adjustable WP APEX suspension, banana-shaped cast aluminum swingarm, and aggressive streetfighter styling.'
  },
  {
    id: 'cb350',
    bike_name: "H'ness CB350 Legacy",
    brand: 'Honda',
    category: 'Cruiser',
    price: 209857.00,
    stock: 7,
    is_featured: 1,
    engine: '348.36 cc, 4-Stroke SI Engine Air-Cooled',
    max_power: '20.78 bhp @ 5500 rpm',
    max_torque: '30.0 Nm @ 3000 rpm',
    mileage: '35.0 km/l',
    fuel_capacity: '15 Litres',
    transmission: '5-Speed with Assist & Slipper Clutch',
    brakes: 'Dual Channel ABS with HSTC (Traction Control)',
    color: 'Precious Red Metallic',
    image: 'assets/images/bikes/bike_cb350.jpg',
    description: 'Classic Japanese roadster silhouette fused with modern engineering sophistication. Authoritative deep exhaust note, Honda Selectable Torque Control (HSTC), voice-controlled smartphone connectivity, and silky smooth gearshifts.'
  },
  {
    id: 'bmwg310',
    bike_name: 'G 310 GS Adventure',
    brand: 'BMW',
    category: 'Adventure',
    price: 330000.00,
    stock: 3,
    is_featured: 1,
    engine: '313.0 cc, Single-Cylinder Water-Cooled 4-Valve',
    max_power: '34.0 bhp @ 9250 rpm',
    max_torque: '28.0 Nm @ 7500 rpm',
    mileage: '30.0 km/l',
    fuel_capacity: '11.5 Litres',
    transmission: '6-Speed Synchromesh',
    brakes: 'BMW Motorrad ABS (Disengageable)',
    color: 'Cosmic Black 3',
    image: 'assets/images/bikes/bike_bmwg310.jpg',
    description: 'Engineered to conquer rough tarmac, dirt gravel, and untamed backroads with supreme comfort. Tall windscreen, gold-anodized upside down forks, 19-inch front adventure wheel, and legendary GS adventure heritage.'
  },
  {
    id: 'hayabusa',
    bike_name: 'Hayabusa GSX1300R',
    brand: 'Suzuki',
    category: 'Tourer',
    price: 1690000.00,
    stock: 2,
    is_featured: 0,
    engine: '1340.0 cc, 4-Stroke Liquid-Cooled In-line 4 DOHC',
    max_power: '190.0 bhp @ 9700 rpm',
    max_torque: '150.0 Nm @ 7000 rpm',
    mileage: '18.0 km/l',
    fuel_capacity: '20 Litres',
    transmission: '6-Speed Constant Mesh with Bi-directional Quickshifter',
    brakes: 'Brembo Stylema 4-Piston with Motion Track ABS',
    color: 'Metallic Thunder Gray',
    image: 'assets/images/bikes/bike_hayabusa.jpg',
    description: 'The undisputed king of hyper-touring aerodynamics. Suzuki Intelligent Ride System (S.I.R.S.), cruise control, multiple power modes, bidirectional quickshifter, and unmatched high-speed highway composure.'
  },
  {
    id: 'gt650',
    bike_name: 'Continental GT 650 Cafe Racer',
    brand: 'Royal Enfield',
    category: 'Cruiser',
    price: 345000.00,
    stock: 4,
    is_featured: 1,
    engine: '648.0 cc, Parallel Twin 4-Stroke SOHC Air-Oil Cooled',
    max_power: '47.0 bhp @ 7250 rpm',
    max_torque: '52.3 Nm @ 5150 rpm',
    mileage: '25.0 km/l',
    fuel_capacity: '12.5 Litres',
    transmission: '6-Speed with Assist & Slipper Clutch',
    brakes: 'Dual Channel ABS (ByBre)',
    color: 'British Racing Green',
    image: 'assets/images/bikes/bike_gt650.jpg',
    description: 'Authentic 1960s British cafe racer heritage with sculpted knee-recess fuel tank, clip-on handlebars, rear-set footpegs, and an unmistakable 270-degree parallel-twin cross-plane exhaust rumble that stirs the soul.'
  },
  {
    id: 'hdx440',
    bike_name: 'X440 Denim Edition',
    brand: 'Harley-Davidson',
    category: 'Cruiser',
    price: 279500.00,
    stock: 6,
    is_featured: 1,
    engine: '440.0 cc, Single Cylinder Air-Oil Cooled SOHC',
    max_power: '27.0 bhp @ 6000 rpm',
    max_torque: '38.0 Nm @ 4000 rpm',
    mileage: '35.0 km/l',
    fuel_capacity: '13.5 Litres',
    transmission: '6-Speed with Assist & Slipper Clutch',
    brakes: 'Dual Channel ABS (320mm Front Disc)',
    color: 'Mustard Denim',
    image: 'assets/images/bikes/bike_hdx440.jpg',
    description: 'Iconic American muscular styling engineered for real-world roads. Mid-range torque powerhouse with KYB inverted front forks, LED headlamp with signature DRL ring, and deep trademark Harley exhaust rumble.'
  },
  {
    id: 'rr310',
    bike_name: 'Apache RR 310 BTO',
    brand: 'TVS',
    category: 'Sports',
    price: 272000.00,
    stock: 5,
    is_featured: 0,
    engine: '312.2 cc, Single Cylinder Liquid Cooled Reverse Inclined DOHC',
    max_power: '34.0 bhp @ 9700 rpm',
    max_torque: '27.3 Nm @ 7700 rpm',
    mileage: '33.0 km/l',
    fuel_capacity: '11 Litres',
    transmission: '6-Speed Race-Tuned Slipper Clutch',
    brakes: 'Dual Channel ABS (Track / Urban / Rain / Sport modes)',
    color: 'Racing Red',
    image: 'assets/images/bikes/bike_rr310.jpg',
    description: 'Wind-tunnel tested shark-inspired aerodynamics. Features 4 distinct riding modes, vertical race dashboard, Michelin Road 5 tires, Bluetooth SmartXonnect, and track-honed multi-adjustable suspension.'
  },
  {
    id: 'splendor',
    bike_name: 'Splendor Plus XTEC',
    brand: 'Hero',
    category: 'Commuter',
    price: 79900.00,
    stock: 12,
    is_featured: 0,
    engine: '97.2 cc, Air-Cooled 4-Stroke Single Cylinder OHC',
    max_power: '7.9 bhp @ 8000 rpm',
    max_torque: '8.05 Nm @ 6000 rpm',
    mileage: '65.0 km/l',
    fuel_capacity: '9.8 Litres',
    transmission: '4-Speed Constant Mesh',
    brakes: 'Integrated Braking System (IBS)',
    color: 'Sparkling Beta Blue',
    image: 'assets/images/bikes/bike_splendor.jpg',
    description: 'The undisputed national benchmark of unbeatable fuel economy, rugged reliability, and daily utility. Equipped with full digital speedometer, Bluetooth call/SMS alerts, and i3S idle stop-start technology.'
  },
  {
    id: 'ns200',
    bike_name: 'Pulsar NS200 Dual ABS',
    brand: 'Bajaj',
    category: 'Commuter',
    price: 149000.00,
    stock: 9,
    is_featured: 0,
    engine: '199.5 cc, Liquid Cooled Triple Spark 4-Valve FI DTS-i',
    max_power: '24.5 bhp @ 9750 rpm',
    max_torque: '18.74 Nm @ 8000 rpm',
    mileage: '36.0 km/l',
    fuel_capacity: '12 Litres',
    transmission: '6-Speed Manual',
    brakes: 'Dual Channel ABS with Grimeca Calipers',
    color: 'Glossy Ebony Black',
    image: 'assets/images/bikes/bike_ns200.jpg',
    description: 'Naked streetfighter styling with raw acceleration and perimeter frame rigidity. Inverted front forks, gear position indicator, and triple-spark DTS-i engine make it an adrenaline machine for city riders.'
  }
];

/**
 * Auto-fill helper function
 */
function applyBikePreset(presetId) {
  const bike = BIKE_PRESETS.find(b => b.id === presetId);
  if (!bike) return false;

  // Set standard fields
  if (document.getElementById('bike_name')) document.getElementById('bike_name').value = bike.bike_name;
  if (document.getElementById('brand')) document.getElementById('brand').value = bike.brand;
  if (document.getElementById('price')) document.getElementById('price').value = bike.price.toFixed(2);
  if (document.getElementById('stock')) document.getElementById('stock').value = bike.stock;
  if (document.getElementById('engine')) document.getElementById('engine').value = bike.engine;
  if (document.getElementById('max_power')) document.getElementById('max_power').value = bike.max_power;
  if (document.getElementById('max_torque')) document.getElementById('max_torque').value = bike.max_torque;
  if (document.getElementById('mileage')) document.getElementById('mileage').value = bike.mileage;
  if (document.getElementById('fuel_capacity')) document.getElementById('fuel_capacity').value = bike.fuel_capacity;
  if (document.getElementById('transmission')) document.getElementById('transmission').value = bike.transmission;
  if (document.getElementById('brakes')) document.getElementById('brakes').value = bike.brakes;
  if (document.getElementById('color')) document.getElementById('color').value = bike.color;
  if (document.getElementById('description')) document.getElementById('description').value = bike.description;
  if (document.getElementById('custom_image_path')) document.getElementById('custom_image_path').value = bike.image;

  // Featured checkbox
  const featCb = document.querySelector('input[name="is_featured"]');
  if (featCb) featCb.checked = (bike.is_featured === 1);

  // Match category dropdown
  const catSelect = document.getElementById('category_id');
  if (catSelect) {
    for (let i = 0; i < catSelect.options.length; i++) {
      if (catSelect.options[i].text.toLowerCase().trim() === bike.category.toLowerCase().trim()) {
        catSelect.selectedIndex = i;
        break;
      }
    }
  }

  // Update image preview
  updateLivePhotoPreview(bike.image, bike.bike_name);

  // Show visual feedback badge
  const feedback = document.getElementById('autoFillFeedback');
  if (feedback) {
    feedback.innerHTML = `✨ <strong>Auto-Filled Real Details & Photo</strong> for <em>${bike.bike_name}</em> (${bike.brand})`;
    feedback.style.display = 'block';
    setTimeout(() => { feedback.style.display = 'none'; }, 6000);
  }

  return true;
}

/**
 * Updates the visual live photo preview in the form
 */
function updateLivePhotoPreview(src, title) {
  const previewImg = document.getElementById('liveBikePhotoPreview');
  const previewContainer = document.getElementById('photoPreviewContainer');
  const previewLabel = document.getElementById('photoPreviewLabel');

  if (previewImg && previewContainer) {
    let finalSrc = src;
    if (!src.startsWith('http://') && !src.startsWith('https://') && !src.startsWith('/')) {
      finalSrc = (window.SITE_URL || '') + '/' + src.replace(/^\/+/, '');
    }
    previewImg.src = finalSrc;
    previewContainer.style.display = 'block';
    if (previewLabel) previewLabel.textContent = title ? `${title} (Live Photo Preview)` : 'Motorcycle Photo Preview';
  }
}
