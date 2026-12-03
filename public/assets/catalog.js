/* HandiBloom storefront data. Shared by every page. */
window.HB_CATALOG = {
  categories: [
    { id: 'jewelry', name: 'Jewelry', art: 'art-earrings' },
    { id: 'bangles', name: 'Bangles', art: 'art-bangles-red' },
    { id: 'decor', name: 'Home Décor', art: 'art-mandala' },
    { id: 'candles', name: 'Candles', art: 'art-candle' },
    { id: 'accessories', name: 'Accessories', art: 'art-keychains' }
  ],

  makers: [
    { id: 'rekha', name: 'Rekha Studio', initials: 'R', city: 'Bengaluru', since: 2019, note: 'A two-person studio pressing flowers and casting resin since 2019.' },
    { id: 'kai', name: 'Kai & Co.', initials: 'K', city: 'Pune', since: 2021, note: 'Slow-poured candles and reed diffusers blended in small batches.' },
    { id: 'mira', name: 'Mira Weaves', initials: 'M', city: 'Jaipur', since: 2017, note: 'Hand-loomed baskets and wall pieces made with natural fibres.' }
  ],

  products: [
    {
      id: 'earrings-pink',
      name: 'Pink Blossom Resin Earrings',
      cat: 'jewelry', price: 450, compare: 600,
      rating: 4.8, reviews: 120, sold: 982,
      art: 'art-earrings', tint: '#F7F1EA', tag: 'best', maker: 'rekha',
      blurb: 'Hand-poured resin earrings with real pressed blossoms suspended inside, finished with 18k gold plated hooks. Feather-light, and no two pairs are ever identical.',
      colors: [
        { name: 'Blush', tint: '#F9E3E1', art: 'art-earrings' },
        { name: 'Ivory', tint: '#F6F0E3', art: 'art-earrings-ivory' },
        { name: 'Rose', tint: '#F8DDE0', art: 'art-earrings', soldout: true }
      ],
      sizes: [{ name: 'Standard', dim: '3.4 cm' }, { name: 'Long', dim: '4.6 cm' }],
      stock: { Blush: 7, Ivory: 4 },
      materials: [['Resin', 'UV-stable epoxy'], ['Hooks', '18k gold plated brass'], ['Disc', '24 mm diameter'], ['Weight', '2.1 g per earring']]
    },
    {
      id: 'bangle-red',
      name: 'Red Floral Resin Bangle Set',
      cat: 'bangles', price: 650, compare: 800,
      rating: 4.9, reviews: 98, sold: 741,
      art: 'art-bangles-red', tint: '#F8EFEA', tag: 'best', maker: 'rekha',
      blurb: 'Two cast-resin bangles scattered with dried florals and sealed under a soft matte finish. Sold as a set of two.',
      colors: [
        { name: 'Coral', tint: '#F8EFEA', art: 'art-bangles-red' },
        { name: 'Sage', tint: '#EFF3EC', art: 'art-bangles-sage' }
      ],
      sizes: [{ name: 'Small', dim: '2.4"' }, { name: 'Medium', dim: '2.6"' }, { name: 'Large', dim: '2.8"' }],
      stock: { Coral: 11, Sage: 6 },
      materials: [['Resin', 'UV-stable epoxy'], ['Finish', 'Matte, hand-sanded'], ['Set', 'Two bangles'], ['Width', '12 mm']]
    },
    {
      id: 'bangle-velvet',
      name: 'Velvet Fabric Bangle Set',
      cat: 'bangles', price: 520,
      rating: 4.7, reviews: 76, sold: 512,
      art: 'art-bangles-velvet', tint: '#F6EDE7', tag: null, maker: 'rekha',
      blurb: 'Silk-wrapped brass bangles finished with hand-set gold beadwork. Light enough for all-day wear.',
      colors: [{ name: 'Burgundy', tint: '#F6EDE7', art: 'art-bangles-velvet' }],
      sizes: [{ name: 'Medium', dim: '2.6"' }, { name: 'Large', dim: '2.8"' }],
      stock: { Burgundy: 9 },
      materials: [['Base', 'Brass'], ['Wrap', 'Silk velvet'], ['Beads', 'Gold plated'], ['Set', 'Two bangles']]
    },
    {
      id: 'bangle-ocean',
      name: 'Ocean Blue Shell Bangle',
      cat: 'bangles', price: 480,
      rating: 4.8, reviews: 92, sold: 603,
      art: 'art-bangle-blue', tint: '#EFF3F4', tag: null, maker: 'rekha',
      blurb: 'Lapis-toned beads strung on elastic with tiny shell spacers and a gold accent. Slips on, no clasp.',
      colors: [{ name: 'Ocean', tint: '#EFF3F4', art: 'art-bangle-blue' }],
      sizes: [{ name: 'Free size', dim: 'stretch' }],
      stock: { Ocean: 14 },
      materials: [['Beads', 'Glass, dyed'], ['Spacers', 'Natural shell'], ['Thread', 'Elastic cord'], ['Diameter', '64 mm']]
    },
    {
      id: 'bangle-sage',
      name: 'Sage Leaf Resin Bangle',
      cat: 'bangles', price: 510, compare: 640,
      rating: 4.6, reviews: 41, sold: 188,
      art: 'art-bangles-sage', tint: '#EFF3EC', tag: 'new', maker: 'rekha',
      blurb: 'Pressed eucalyptus leaves cast in sage resin. A quieter piece for everyday.',
      colors: [{ name: 'Sage', tint: '#EFF3EC', art: 'art-bangles-sage' }],
      sizes: [{ name: 'Medium', dim: '2.6"' }],
      stock: { Sage: 5 },
      materials: [['Resin', 'UV-stable epoxy'], ['Botanical', 'Pressed eucalyptus'], ['Finish', 'Gloss'], ['Width', '14 mm']]
    },
    {
      id: 'earrings-ivory',
      name: 'Ivory Petal Resin Earrings',
      cat: 'jewelry', price: 390,
      rating: 4.6, reviews: 64, sold: 402,
      art: 'art-earrings-ivory', tint: '#F8F2E7', tag: null, maker: 'rekha',
      blurb: 'The softest pair in the studio: ivory resin with amber petals and slim gold hooks.',
      colors: [
        { name: 'Ivory', tint: '#F8F2E7', art: 'art-earrings-ivory' },
        { name: 'Blush', tint: '#F9E3E1', art: 'art-earrings' }
      ],
      sizes: [{ name: 'Standard', dim: '3.4 cm' }, { name: 'Long', dim: '4.6 cm' }],
      stock: { Ivory: 8, Blush: 7 },
      materials: [['Resin', 'UV-stable epoxy'], ['Hooks', '18k gold plated brass'], ['Disc', '22 mm diameter'], ['Weight', '1.9 g']]
    },
    {
      id: 'pendant-mist',
      name: 'Ocean Mist Resin Pendant',
      cat: 'jewelry', price: 560, compare: 700,
      rating: 4.9, reviews: 81, sold: 336,
      art: 'art-pendant', tint: '#F0F4F5', tag: 'new', maker: 'rekha',
      blurb: 'A single domed pendant on a fine gold cable chain, with a pressed blossom set off-centre.',
      colors: [{ name: 'Blush', tint: '#F0F4F5', art: 'art-pendant' }],
      sizes: [{ name: '45 cm', dim: 'chain' }, { name: '55 cm', dim: 'chain' }],
      stock: { Blush: 6 },
      materials: [['Pendant', 'Resin, 30 mm'], ['Chain', 'Gold plated, 45 cm'], ['Clasp', 'Lobster'], ['Weight', '3.4 g']]
    },
    {
      id: 'rings-rose',
      name: 'Rose Clay Ring Set',
      cat: 'jewelry', price: 430,
      rating: 4.5, reviews: 37, sold: 154,
      art: 'art-rings', tint: '#F8F0EC', tag: 'new', maker: 'rekha',
      blurb: 'Three stacking rings with tiny resin cabochons. Adjustable band, so sizing is forgiving.',
      colors: [{ name: 'Rose', tint: '#F8F0EC', art: 'art-rings' }],
      sizes: [{ name: 'Adjustable', dim: 'free' }],
      stock: { Rose: 12 },
      materials: [['Band', 'Gold plated brass'], ['Stone', 'Resin, 8 mm'], ['Set', 'Three rings']]
    },
    {
      id: 'candle-bloom',
      name: 'Bloom Soy Wax Candle',
      cat: 'candles', price: 340,
      rating: 4.8, reviews: 54, sold: 688,
      art: 'art-candle', tint: '#F1F2EC', tag: null, maker: 'kai',
      blurb: 'A slow-poured soy candle in a glass tumbler, scented with white tea and a little jasmine.',
      colors: [{ name: 'Clear', tint: '#F1F2EC', art: 'art-candle' }],
      sizes: [{ name: '180 g', dim: '32 h' }, { name: '320 g', dim: '46 h' }],
      stock: { Clear: 21 },
      materials: [['Wax', 'Soy blend'], ['Wick', 'Cotton'], ['Burn time', '32 hours'], ['Vessel', 'Recyclable glass']]
    },
    {
      id: 'candle-duo',
      name: 'Sandalwood Candle Duo',
      cat: 'candles', price: 590, compare: 740,
      rating: 4.7, reviews: 41, sold: 297,
      art: 'art-candle', tint: '#F5EFE4', tag: null, maker: 'kai',
      blurb: 'Two warm-wood candles in amber glass, boxed together. A good housewarming pair.',
      colors: [{ name: 'Amber', tint: '#F5EFE4', art: 'art-candle' }],
      sizes: [{ name: 'Duo', dim: '2 × 180 g' }],
      stock: { Amber: 10 },
      materials: [['Wax', 'Soy blend'], ['Scent', 'Sandalwood, vetiver'], ['Burn time', '32 hours each'], ['Vessel', 'Amber glass']]
    },
    {
      id: 'candle-tealights',
      name: 'Sea Glass Tealight Trio',
      cat: 'candles', price: 280,
      rating: 4.6, reviews: 33, sold: 241,
      art: 'art-tealights', tint: '#F2F4F0', tag: 'new', maker: 'kai',
      blurb: 'Three tiny sea-glass tealights that pool into a soft blue when lit.',
      colors: [{ name: 'Sea', tint: '#F2F4F0', art: 'art-tealights' }],
      sizes: [{ name: 'Trio', dim: '3 × 60 g' }],
      stock: { Sea: 18 },
      materials: [['Wax', 'Soy blend'], ['Burn time', '8 hours each'], ['Vessel', 'Sea glass'], ['Set', 'Three']]
    },
    {
      id: 'decor-star',
      name: 'Woven Star Wall Décor',
      cat: 'decor', price: 720,
      rating: 4.9, reviews: 66, sold: 312,
      art: 'art-mandala', tint: '#F7F1E7', tag: 'best', maker: 'mira',
      blurb: 'A rattan star, hand-woven over a bamboo frame. Silk thread runs through the centre.',
      colors: [{ name: 'Natural', tint: '#F7F1E7', art: 'art-mandala' }],
      sizes: [{ name: '30 cm', dim: 'small' }, { name: '45 cm', dim: 'large' }],
      stock: { Natural: 14 },
      materials: [['Frame', 'Bamboo'], ['Weave', 'Rattan'], ['Accent', 'Silk thread'], ['Hanging', 'Cotton loop']]
    },
    {
      id: 'decor-wreath',
      name: 'Dried Bloom Wreath',
      cat: 'decor', price: 690, compare: 820,
      rating: 4.7, reviews: 44, sold: 176,
      art: 'art-wreath', tint: '#F4F3EC', tag: null, maker: 'mira',
      blurb: 'Eucalyptus and dried blooms on a willow base. Keeps its colour for years.',
      colors: [{ name: 'Natural', tint: '#F4F3EC', art: 'art-wreath' }],
      sizes: [{ name: '28 cm', dim: 'round' }],
      stock: { Natural: 8 },
      materials: [['Base', 'Willow'], ['Botanicals', 'Dried eucalyptus'], ['Ribbon', 'Cotton']]
    },
    {
      id: 'decor-basket',
      name: 'Seagrass Storage Basket',
      cat: 'decor', price: 640,
      rating: 4.8, reviews: 52, sold: 388,
      art: 'art-basket', tint: '#F6EFE3', tag: null, maker: 'mira',
      blurb: 'A deep seagrass basket with leather handles. Fits a throw, or a shelf of clutter.',
      colors: [{ name: 'Natural', tint: '#F6EFE3', art: 'art-basket' }],
      sizes: [{ name: 'Medium', dim: '32 cm' }, { name: 'Large', dim: '42 cm' }],
      stock: { Natural: 16 },
      materials: [['Weave', 'Seagrass'], ['Handles', 'Vegetable-tanned leather'], ['Lining', 'Cotton']]
    },
    {
      id: 'keychain-trio',
      name: 'Terracotta Keychain Trio',
      cat: 'accessories', price: 260,
      rating: 4.4, reviews: 19, sold: 132,
      art: 'art-keychains', tint: '#FBF1E6', tag: null, maker: 'rekha',
      blurb: 'Three baked-clay charms on brass rings. Sold together, gifted together.',
      colors: [{ name: 'Terracotta', tint: '#FBF1E6', art: 'art-keychains' }],
      sizes: [{ name: 'Trio', dim: '3 charms' }],
      stock: { Terracotta: 24 },
      materials: [['Charm', 'Air-dry clay'], ['Ring', 'Brass'], ['Finish', 'Matte seal']]
    },
    {
      id: 'bookmark-bloom',
      name: 'Pressed Bloom Bookmark',
      cat: 'accessories', price: 180,
      rating: 4.5, reviews: 28, sold: 206,
      art: 'art-bookmark', tint: '#FBF5EA', tag: 'new', maker: 'mira',
      blurb: 'A hand-bound paper bookmark with a real pressed blossom sealed inside.',
      colors: [{ name: 'Ivory', tint: '#FBF5EA', art: 'art-bookmark' }],
      sizes: [{ name: 'Standard', dim: '15 cm' }],
      stock: { Ivory: 30 },
      materials: [['Paper', 'Cotton rag'], ['Preserved', 'Pressed blossom'], ['Tassel', 'Silk']]
    },
    {
      id: 'diffuser-amber',
      name: 'Amber Reed Diffuser',
      cat: 'accessories', price: 620,
      rating: 4.6, reviews: 23, sold: 118,
      art: 'art-diffuser', tint: '#F7F0E2', tag: null, maker: 'kai',
      blurb: 'Amber oil and rattan reeds in a glass bottle. A quiet scent for a hallway.',
      colors: [{ name: 'Amber', tint: '#F7F0E2', art: 'art-diffuser' }],
      sizes: [{ name: '100 ml', dim: '8 weeks' }],
      stock: { Amber: 11 },
      materials: [['Base', 'Fragrance oil'], ['Reeds', 'Rattan'], ['Bottle', 'Glass'], ['Lasts', '8 weeks']]
    },
    {
      id: 'felt-posy',
      name: 'Felt Flower Posy',
      cat: 'decor', price: 320,
      rating: 4.4, reviews: 31, sold: 164,
      art: 'art-feltflowers', tint: '#FDFBF7', tag: null, maker: 'mira',
      blurb: 'Six hand-cut felt flowers on wrapped stems. Never needs water.',
      colors: [{ name: 'Mixed', tint: '#FDFBF7', art: 'art-feltflowers' }],
      sizes: [{ name: 'Posy', dim: '6 stems' }],
      stock: { Mixed: 15 },
      materials: [['Flowers', 'Wool felt'], ['Stems', 'Paper-wrapped wire'], ['Set', 'Six stems']]
    }
  ],

  reviews: [
    { name: 'Ananya R.', initials: 'AR', stars: 5, date: '2 weeks ago', verified: true, photos: true, title: 'Lighter than I expected', body: 'Wore these to a wedding and forgot I had them on. The petals look real because they are — you can see the veins. Packaging was lovely too.', helpful: 34 },
    { name: 'Meera K.', initials: 'MK', stars: 5, date: '1 month ago', verified: true, photos: false, title: 'The gold hooks are solid', body: 'I have sensitive ears and these have not irritated them once. Third order from this studio and the quality is consistent.', helpful: 21 },
    { name: 'Divya S.', initials: 'DS', stars: 4, date: '1 month ago', verified: true, photos: true, title: 'Slightly deeper in colour', body: 'Mine came a touch deeper than the photo, which I actually prefer. Took six days to arrive. Would gift these.', helpful: 12 },
    { name: 'Rhea T.', initials: 'RT', stars: 5, date: '2 months ago', verified: true, photos: false, title: 'Bought two pairs', body: 'One for me and one for my sister. Both arrived in the same week, beautifully boxed. The resin has no bubbles at all.', helpful: 18 },
    { name: 'Kabir N.', initials: 'KN', stars: 4, date: '2 months ago', verified: false, photos: false, title: 'Gift-wrapped nicely', body: 'Ordered the gift wrap and it genuinely looked like a boutique. Slightly slow dispatch but they told me that upfront.', helpful: 7 },
    { name: 'Sana P.', initials: 'SP', stars: 5, date: '3 months ago', verified: true, photos: true, title: 'Everyday pair now', body: 'Have worn these four days a week for a month. No clouding, no bent hooks, still look new.', helpful: 25 }
  ]
};
