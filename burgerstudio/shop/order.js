// Dominio independiente del DOM. Toda suma de USD se realiza en centavos.
(() => {
  const c=BurgerShop.catalogo;
  const cents=n=>Math.round(n*100);
  const validMoney=(n,min=0)=>Number.isFinite(n)&&n>=min&&n<=1000000&&Math.abs(cents(n)-n*100)<0.000001;
  function defaults(){
    return {tasaCambio:c.tasaCambio,zonas:{...c.zonas},productos:Object.fromEntries(c.productos.map(p=>[p.id,{precio:p.precio,disponible:p.disponible}]))};
  }
  function validate(s){
    return s && validMoney(s.tasaCambio,0.01) && Object.keys(c.zonas).every(z=>validMoney(s.zonas?.[z])) &&
      c.productos.every(p=>validMoney(s.productos?.[p.id]?.precio)&&typeof s.productos[p.id].disponible==="boolean");
  }
  const key="burgershop.template.settings.v1";
  function load(){
    try { const saved=JSON.parse(localStorage.getItem(key)); if(validate(saved)) return saved; } catch {}
    return defaults();
  }
  function save(s){
    if(!validate(s)) throw Error("Revisa los importes ingresados.");
    localStorage.setItem(key,JSON.stringify(s));
  }
  const item=id=>c.productos.find(p=>p.id===id);
  function lineCost(line,s){
    const p=item(line.id);
    return cents(s.productos[p.id].precio)+line.extras.reduce((sum,e)=>sum+cents(p.extras[e]),0);
  }
  function detail(line){
    return [line.termino,line.quitar.length && "Sin "+line.quitar.join(", "),line.extras.length && "Extras: "+line.extras.map(e=>e+" (+$"+item(line.id).extras[e].toFixed(2)+")").join(", "),line.notas && "Nota: "+line.notas].filter(Boolean).join(" · ");
  }
  function totals(cart,s){
    const subtotal=cart.lineas.reduce((sum,l)=>sum+lineCost(l,s)*l.cantidad,0);
    const envio=cart.modalidad==="Delivery" && cart.lineas.length ? cents(s.zonas[cart.zona] || 0):0;
    const promo=envio>0 && c.promociones.find(p=>cart.zona===p.zona && subtotal>cents(p.mayorQue));
    const delivery=promo?0:envio;
    return {subtotal,delivery,total:subtotal+delivery,promo:promo?.nombre};
  }
  const dual=(centavos,s)=>"$"+(centavos/100).toFixed(2)+" / Bs. "+(Math.round(centavos*s.tasaCambio)/100).toLocaleString("es-VE",{minimumFractionDigits:2,maximumFractionDigits:2});
  function link(cart,s){
    if(!cart.lineas.length || cart.lineas.some(l=>!s.productos[l.id].disponible)) throw Error("El carrito está vacío o contiene platos agotados.");
    if(!c.pagos.includes(cart.pago)||!["Delivery","Pick-up"].includes(cart.modalidad)) throw Error("Selecciona modalidad y pago.");
    if(cart.modalidad==="Delivery" && !Object.hasOwn(c.zonas,cart.zona)) throw Error("Selecciona tu zona.");
    const t=totals(cart,s);
    const lines=["*Burger Studio · Pedido de maqueta*",...cart.lineas.flatMap(l=>[
      l.cantidad+" × "+item(l.id).nombre+" — "+dual(lineCost(l,s)*l.cantidad,s), detail(l)
    ].filter(Boolean)), "", "Modalidad: "+cart.modalidad, cart.modalidad==="Delivery" && "Zona: "+cart.zona,
      "Pago: "+cart.pago,"Subtotal: "+dual(t.subtotal,s),"Delivery: "+dual(t.delivery,s),t.promo,
      "*Total: "+dual(t.total,s)+"*","Tasa: "+s.tasaCambio+" Bs./USD"];
    return "https://wa.me/"+c.telefono+"?text="+encodeURIComponent(lines.filter(v=>typeof v==="string").join("\n"));
  }
  BurgerShop.order={key,defaults,load,save,item,lineCost,detail,totals,dual,link,cents};
})();
