// Datos de demostración. Importes en USD; la tasa no es una cotización en vivo.
window.BurgerShop = {};
(() => {
  const categorias = {hamburguesas:"Hamburguesas", perros:"Perros/Pepitos", combos:"Combos", raciones:"Raciones", bebidas:"Bebidas"};
  const extras = {tocineta:1.5, "doble queso":1, huevo:0.75};
  const terminos = [];
  function plato(id,nombre,descripcion,precio,categoria,quitar=[],etiquetas=[]) {
    const carne = categoria === "hamburguesas" || categoria === "combos";
    return {id,nombre,descripcion,precio,categoria,etiquetas,disponible:true,
      opciones:{terminos:carne ? terminos : [],quitar}, extras:carne || categoria==="perros" ? extras : {}};
  }
  const productos = [
    plato("doble","Hamburguesa doble","Doble carne, cheddar y lechuga en pan tostado.",8,"hamburguesas",["lechuga","tomate","cebolla","queso"],["Favorita"]),
    plato("cremosa","Hamburguesas","Carne, tocineta, queso y salsa cremosa.",7,"hamburguesas",["tocineta","queso","tomate","cebolla","salsa"],["Especial"]),
    plato("clasica","Hamburguesa clásica","Carne, cheddar, tomate, lechuga y salsa de la casa.",5.5,"hamburguesas",["tomate","lechuga","cebolla","salsa"],["Clásica"]),
    plato("especial","Perro polaco","Salchicha polaca, cebolla morada y salsa especial.",4.5,"perros",["cebolla","salsa"],["Recomendado"]),
    plato("perros-con-queso","Perros calientes","Salchicha con queso, carne, cebolla y cilantro.",4,"perros",["cebolla","cilantro","queso"]),
    plato("combo","Combo clásico","Hamburguesa clásica, papas y bebida.",9,"combos",["tomate","lechuga","cebolla"],["Nuevo"]),
    plato("papas","Papas fritas","Ración individual de papas.",2.5,"raciones"),
    plato("refresco","Refresco","Una bebida individual.",1.5,"bebidas")
  ];
  const horario = Object.fromEntries(["lunes","martes","miércoles","jueves","viernes","sábado","domingo"].map(d=>[d,d==="martes"?null:["11:30","23:30"]]));
  BurgerShop.catalogo = {categorias,productos,horario,telefono:"000000000000",pinDemo:"2468",tasaCambio:1000,
    zonas:{"Zona Centro":1.5,"Zona Norte":2,"Zona Sur":2.5,"Zona Este":3,"Zona Oeste":3.5},
    pagos:["Pago Móvil","Zelle","Efectivo ($)","Punto de Venta"],
    aviso:"Maqueta Demo · Delivery gratis en Zona Centro en compras mayores a $15.",
    promociones:[{nombre:"Delivery gratis en Zona Centro",zona:"Zona Centro",mayorQue:15}],
    resenas:[
      ["Sofía M.","Excelente presentación en la maqueta de menú. La hamburguesa doble con cheddar y pan tostado luce increíble."],
      ["Carlos R.","Muy práctico poder personalizar los ingredientes desde el teléfono y ver el total en dólares y bolívares al instante."],
      ["Lucía G.","Pedí la hamburguesa clásica con queso cheddar y salsa de la casa; llegó caliente, con pan suave y vegetales frescos."],
      ["Mateo V.","Excelente opción para mostrar combos y acompañamientos. Las papas fritas y el cálculo de delivery funcionan súper claro."],
      ["Valentina P.","El perro polaco y los perros con queso destacan muy bien en el catálogo. Diseño limpio, rápido y fácil de usar."]
    ],
    maps:"https://www.google.com/maps",
    waze:"https://www.waze.com/"};
})();
