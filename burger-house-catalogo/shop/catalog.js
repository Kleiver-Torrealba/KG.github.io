// Reference data adapted from Burger House Naguanagua's original store demo.
export const shop = {
  whatsapp: '',
  rate: 45.50,
  opensAt: 12,
  closesAt: 23,
  // Set the published URL here to use its QR while presenting a local copy.
  menuUrl: '',
};

export const categories = [
  ['all', 'Todos'],
  ['burgers', 'Hamburguesas'],
  ['combos', 'Combos'],
  ['sides', 'Acompañantes'],
  ['drinks', 'Bebidas'],
  ['desserts', 'Postres'],
  ['dogs', 'Perros calientes'],
];

const extras = [
  { name: 'Tocineta', cents: 150 },
  { name: 'Queso cheddar', cents: 100 },
  { name: 'Doble carne', cents: 250 },
];

function dish(id, name, category, cents, description, { photo, remove = [], promo = false } = {}) {
  return {
    id, name, category, cents, description, photo, remove, promo,
    extras: ['burgers', 'combos'].includes(category) ? extras : [],
  };
}

export const products = [
  dish('doble', 'Hamburguesa doble', 'burgers', 800, 'Doble carne a la plancha, cheddar y lechuga en pan tostado.', { photo: 'doble.jpg', remove: ['Cheddar', 'Lechuga'] }),
  dish('cremosa', 'Hamburguesa cremosa', 'burgers', 700, 'Carne a la plancha con tocineta, queso y salsa cremosa.', { photo: 'cremosa.jpg', remove: ['Tocineta', 'Queso', 'Salsa cremosa'] }),
  dish('clasica', 'Hamburguesa clásica', 'burgers', 550, 'Carne, cheddar, tomate, lechuga y salsa de la casa.', { photo: 'clasica.jpg', remove: ['Cheddar', 'Tomate', 'Lechuga', 'Salsa de la casa'] }),
  dish('combo-doble', 'Combo Doble House', 'combos', 1100, 'Hamburguesa doble, papas fritas y refresco.', { photo: 'doble.jpg', remove: ['Cheddar', 'Lechuga'], promo: true }),
  dish('combo', 'Combo Clásico', 'combos', 900, 'Hamburguesa clásica, papas fritas y refresco.', { photo: 'clasica.jpg', remove: ['Cheddar', 'Tomate', 'Lechuga', 'Salsa de la casa'], promo: true }),
  dish('papas', 'Papas fritas', 'sides', 250, 'Ración individual de papas fritas crujientes.', { photo: 'papas.jpg' }),
  dish('refresco', 'Refresco', 'drinks', 150, 'Bebida gaseosa fría de 355 ml.'),
  dish('brownie', 'Brownie de chocolate', 'desserts', 300, 'Brownie de cacao con trozos de chocolate.'),
  dish('especial', 'Perro polaco', 'dogs', 450, 'Salchicha polaca, cebolla morada y salsa especial.', { photo: 'especial.jpg', remove: ['Cebolla morada', 'Salsa especial'] }),
  dish('perros-con-queso', 'Perro caliente con queso', 'dogs', 400, 'Salchicha con queso, carne, cebolla y cilantro.', { photo: 'perros-con-queso.jpg', remove: ['Queso', 'Cebolla', 'Cilantro'] }),
];

export const productById = new Map(products.map(product => [product.id, product]));

export const locations = [
  {
    name: 'El Viñedo',
    address: 'Av. Bolívar Norte, cruce con calle 139, local 04, El Viñedo, Valencia, Carabobo.',
    phone: '(0241) 000-0101',
    coordinates: '10.2109,-68.0065',
  },
  {
    name: 'San Diego',
    address: 'Av. Don Julio Centeno, C. C. Valle del Norte, local 12, San Diego, Carabobo.',
    phone: '(0241) 000-0102',
    coordinates: '10.2521,-67.9540',
  },
];
