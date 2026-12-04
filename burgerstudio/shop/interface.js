// Adaptadores de presentación: el catálogo y el cálculo del ticket viven en módulos separados.
(() => {
  const c=BurgerShop.catalogo, o=BurgerShop.order, $=s=>document.querySelector(s);
  let ajustes=o.load();
  const cart={lineas:[],modalidad:"Pick-up",zona:"",pago:c.pagos[0]};
  const catalogViews=new Map();
  function el(tag,text,props={}) {
    const n=document.createElement(tag);
    if(text!=null) n.textContent=text;
    Object.assign(n,props);
    return n;
  }
  function action(text,fn) {
    const b=el("button",text,{type:"button"}); b.addEventListener("click",fn); return b;
  }
  function label(text,input){const l=el("label",text+" ");l.append(input);return l;}
  function fieldset(title){const f=el("fieldset");f.append(el("legend",title));return f;}
  function select(values,current){
    const n=el("select");
    values.forEach(v=>n.add(new Option(v||"Selecciona una zona",v)));
    n.value=current;return n;
  }
  function details(title){const n=el("details");n.append(el("summary",title));return n;}
  function link(title,url){return el("a",title,{href:url,target:"_blank",rel:"noopener noreferrer"});}
  function segmentedChoice(selectNode,values,current,gridClass){
    selectNode.classList.add("sr-only");
    selectNode.tabIndex=-1;
    selectNode.setAttribute("aria-hidden","true");
    const group=el("div",null,{className:gridClass});
    values.forEach(v=>{
      const btn=action(v,()=>{
        selectNode.value=v;
        selectNode.dispatchEvent(new Event("change",{bubbles:true}));
        selectNode.dispatchEvent(new Event("input",{bubbles:true}));
      });
      btn.className="shop-seg-btn"+(v===current?" is-active":"");
      btn.setAttribute("aria-pressed",String(v===current));
      group.append(btn);
    });
    return group;
  }
  const dialog=el("dialog"); dialog.dataset.shopDialog="";
  dialog.setAttribute("aria-labelledby","shop-title");document.body.append(dialog);
  let view="", closeTimer=0;
  function closeDialog(){
    if(!dialog.open||dialog.classList.contains("is-closing"))return;
    if(matchMedia("(prefers-reduced-motion: reduce)").matches){dialog.close();return;}
    dialog.classList.add("is-closing");
    const finish=()=>{
      clearTimeout(closeTimer);
      dialog.classList.remove("is-closing");
      if(dialog.open)dialog.close();
    };
    dialog.addEventListener("animationend",e=>{if(e.target===dialog)finish();},{once:true});
    closeTimer=setTimeout(finish,240);
  }
  function panel(title,id){
    clearTimeout(closeTimer);
    dialog.classList.remove("is-closing");
    view=id;
    dialog.dataset.shopView=id;
    const body=el("div");
    dialog.replaceChildren(el("h2",title,{id:"shop-title"}),action("Cerrar",closeDialog),body);
    if(!dialog.open) dialog.showModal();
    return body;
  }
  dialog.addEventListener("click",e=>{if(e.target===dialog)closeDialog();});
  dialog.addEventListener("cancel",e=>{e.preventDefault();closeDialog();});
  dialog.addEventListener("close",()=>{clearTimeout(closeTimer);dialog.classList.remove("is-closing");view="";delete dialog.dataset.shopView;dialog.replaceChildren();});
  function checkboxGroup(parent,title,options){
    const group=fieldset(title),inputs=[];
    for(const [value,text] of options){
      const input=el("input",null,{type:"checkbox",value});inputs.push(input);group.append(label(text,input));
    }
    if(options.length)parent.append(group);
    return ()=>inputs.filter(i=>i.checked).map(i=>i.value);
  }
  function customize(p){
    if(!ajustes.productos[p.id].disponible)return;
    const body=panel(p.nombre,"producto"), f=el("form");body.append(el("p",p.descripcion),f);
    const term=select(p.opciones.terminos,p.opciones.terminos[0]||"");
    if(p.opciones.terminos.length){
      const termWrap=el("div",null,{className:"shop-field"});
      const seg=segmentedChoice(term,p.opciones.terminos,term.value,"shop-segmented");
      term.addEventListener("change",()=>{
        Array.from(seg.children).forEach(btn=>{
          const active=btn.textContent===term.value;
          btn.classList.toggle("is-active",active);
          btn.setAttribute("aria-pressed",String(active));
        });
      });
      termWrap.append(el("span","Término de carne",{className:"shop-field-label"}),term,seg);
      f.append(termWrap);
    }
    const remove=checkboxGroup(f,"Quitar ingredientes",p.opciones.quitar.map(v=>[v,v]));
    const extras=checkboxGroup(f,"Extras por unidad",Object.entries(p.extras).map(([v,n])=>[v,v+" · "+o.dual(o.cents(n),ajustes)]));
    const notes=el("textarea",null,{rows:2,maxLength:300,placeholder:"Ej: salsa aparte, sin cebolla..."});
    function autoGrowNotes(){
      notes.style.height="auto";
      notes.style.height=Math.max(notes.scrollHeight,64)+"px";
    }
    notes.addEventListener("input",autoGrowNotes);
    const total=el("output");
    const footer=el("div",null,{className:"shop-sticky-footer"});
    footer.append(total,el("button","Agregar al carrito",{type:"submit",className:"shop-submit-btn"}));
    f.append(label("Notas",notes),footer);
    function selection(){return {id:p.id,termino:term.value,quitar:remove(),extras:extras(),notas:notes.value.trim()};}
    function update(){
      const [usd,bs]=o.dual(o.lineCost(selection(),ajustes),ajustes).split(" / ");
      total.replaceChildren(el("span",usd,{className:"price-usd"})," ",el("span",bs,{className:"price-bs"}));
    }
    f.addEventListener("input",update);update();
    f.onsubmit=e=>{
      e.preventDefault();
      if(!ajustes.productos[p.id].disponible){closeDialog();return;}
      const value=selection(),key=JSON.stringify(value);
      const existing=cart.lineas.find(l=>l.key===key);
      if(existing) existing.cantidad++;else cart.lineas.push({...value,key,cantidad:1});
      refresh();showCart();
    };
  }
  const cartBtn=action("Carrito (0)",showCart);
  cartBtn.classList.add("shop-cart-fab");
  $(".filter-bar").before(cartBtn);
  function showCart(){
    const body=panel("Tu carrito","carrito");
    if(!cart.lineas.length){
      const empty=el("div",null,{className:"shop-empty-state"});
      const iconWrap=el("div",null,{className:"shop-empty-icon"});
      iconWrap.innerHTML='<svg aria-hidden="true" viewBox="0 0 24 24" class="size-7 fill-none stroke-current" stroke-width="1.8"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>';
      const goMenu=action("Explorar menú",()=>{closeDialog();document.getElementById("antojos")?.scrollIntoView({behavior:"smooth"});});
      goMenu.className="shop-submit-btn";
      empty.append(iconWrap,el("strong","Tu carrito está vacío"),el("p","Agrega hamburguesas, perros o combos desde el menú para armar tu pedido."),goMenu);
      body.append(empty);
      return;
    }
    const list=el("ul");body.append(list);
    cart.lineas.forEach((l,index)=>{
      const row=el("li"),options=o.detail(l);
      const available=ajustes.productos[l.id].disponible;
      const unitCents=o.lineCost(l,ajustes);
      const lineTotalText=(l.cantidad>1?l.cantidad+" uds · ":"")+o.dual(unitCents*l.cantidad,ajustes);
      const rateFormatted=ajustes.tasaCambio.toLocaleString("es-VE",{maximumFractionDigits:2});
      const unitSummary="c/u: "+o.dual(unitCents,ajustes)+" · Tasa: "+rateFormatted+" Bs./$";
      row.append(el("strong",o.item(l.id).nombre+(available?"":" · Agotado")));
      if(options)row.append(el("p",options));
      row.append(el("p",lineTotalText,{className:"shop-line-total"}),el("p",unitSummary,{className:"shop-line-meta"}));
      function change(delta){
        l.cantidad+=delta;if(l.cantidad<=0)cart.lineas.splice(index,1);
        refresh();showCart();
      }
      const plus=action("+",()=>change(1));plus.disabled=!available;
      const minus=action("−",()=>change(-1));
      plus.setAttribute("aria-label","Aumentar "+o.item(l.id).nombre);minus.setAttribute("aria-label","Reducir "+o.item(l.id).nombre);
      const controls=el("div",null,{className:"shop-qty-controls"});
      controls.append(minus,el("span",String(l.cantidad),{className:"shop-qty-num"}),plus,action("Eliminar",()=>change(-l.cantidad)));
      row.append(controls);list.append(row);
    });
    function choice(title,values,key){
      const n=select(values,cart[key]);
      n.onchange=()=>{cart[key]=n.value;showCart();};
      if(key==="modalidad"||key==="pago"){
        const wrap=el("div",null,{className:"shop-field"});
        wrap.append(el("span",title,{className:"shop-field-label"}),n,segmentedChoice(n,values,cart[key],key==="modalidad"?"shop-segmented":"shop-pay-pills"));
        body.append(wrap);
      } else {
        body.append(label(title,n));
      }
    }
    choice("Modalidad",["Pick-up","Delivery"],"modalidad");
    if(cart.modalidad==="Delivery")choice("Zona",["",...Object.keys(c.zonas)],"zona");
    choice("Método de pago",c.pagos,"pago");
    const t=o.totals(cart,ajustes);
    const summary=el("div",null,{className:"shop-summary"});
    summary.append(el("p","Subtotal: "+o.dual(t.subtotal,ajustes)),el("p","Delivery: "+(cart.modalidad==="Delivery"&&!cart.zona?"por calcular":o.dual(t.delivery,ajustes))));
    if(t.promo)summary.append(el("p",t.promo));
    summary.append(el("strong",(cart.modalidad==="Delivery"&&!cart.zona?"Total provisional: ":"Total: ")+o.dual(t.total,ajustes)));
    body.append(summary);
    try{
      const wa=link("Abrir ticket en WhatsApp",o.link(cart,ajustes));
      wa.className="shop-wa-btn";
      body.append(wa);
    }
    catch(error){
      const err=el("p",error.message,{className:"shop-alert"});
      err.setAttribute("role","alert");
      body.append(err);
    }
  }
  function refresh(){
    cartBtn.textContent="Carrito ("+cart.lineas.reduce((n,l)=>n+l.cantidad,0)+")";
    for(const [id,{card,price,button}] of catalogViews){
      const p=ajustes.productos[id];
      const [usd,bs]=o.dual(o.cents(p.precio),ajustes).split(" / ");
      price.replaceChildren(el("span",usd,{className:"price-usd"})," ",el("span",bs,{className:"price-bs"}));
      card.classList.toggle("is-sold-out",!p.disponible);
      button.disabled=!p.disponible;button.textContent=p.disponible?"Personalizar y agregar":"Agotado";
    }
  }
  const stubIcons={
    combos:'<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 11c0-3 2.5-5 6-5s6 2 6 5H4Z"/><path d="M3.5 14h13"/><path d="M5 17h10c0 1.2-1 2-2.2 2H7.2C6 19 5 18.2 5 17Z"/><path d="M18 8h3l-1 11h-2"/></svg>',
    raciones:'<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 10V5m3 5V4m4 6V5m3 5V6"/><path d="M5 10h14l-1.5 9.5a1.5 1.5 0 0 1-1.5 1.5H8a1.5 1.5 0 0 1-1.5-1.5L5 10Z"/></svg>',
    bebidas:'<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10 3h5l-1 5"/><path d="M7 8h10l-1.2 11.5a1.5 1.5 0 0 1-1.5 1.5H9.7a1.5 1.5 0 0 1-1.5-1.5L7 8Z"/><path d="M7.5 12h9"/></svg>'
  };
  // Se conservan las tarjetas y los botones de fotografía del documento de origen.
  for(const p of c.productos){
    const img=$('#menu-grid img[src="assets/'+p.id+'.jpg"]');
    let card=img?.closest(".product");
    if(!card){
      card=el("article",null,{className:"product"});card.dataset.category=p.categoria;
      const stub=el("div",null,{className:"product-visual-stub"});
      stub.innerHTML=stubIcons[p.categoria]||stubIcons.combos;
      const badgeText=p.etiquetas.length?p.etiquetas.join(", "):"Especial";
      const badge=el("span",badgeText,{className:"product-badge"+(p.etiquetas.length?" is-featured":"")});
      stub.append(badge);
      const content=el("div",null,{className:"product-body"});
      const top=el("div"), meta=el("div",null,{className:"product-meta"});
      top.append(el("h3",p.nombre),el("p",p.descripcion,{className:"product-desc"}));
      meta.append(el("span",c.categorias[p.categoria]||"Menú"),el("span",null,{className:"price-tag"}));
      content.append(top,meta);
      card.append(stub,content);$("#menu-grid").append(card);
    }
    const button=action("",()=>customize(p));card.querySelector(".product-body").append(button);
    catalogViews.set(p.id,{card,price:card.querySelector(".price-tag"),button});
  }
  for(const [key,name] of Object.entries({todos:"Todos",...c.categorias})){
    let b=$('[data-filter="'+key+'"]');
    if(!b){b=el("button",null,{type:"button",className:"filter-pill"});b.dataset.filter=key;b.setAttribute("aria-pressed","false");$(".filter-bar").append(b);}
    b.textContent=name+" ("+c.productos.filter(p=>key==="todos"||p.categoria===key).length+")";
  }
  const notice=el("aside",c.aviso);notice.dataset.shopNotice="";$("#site-header").before(notice);
  const promos=details("Promociones de la demo");
  promos.className="shop-promos";promos.open=true;
  c.promociones.forEach(p=>promos.append(el("p",p.nombre+" en pedidos mayores a $"+p.mayorQue+".")));
  cartBtn.before(promos);
  const reviews=el("div",null,{className:"shell shop-reviews"});
  const reviewsHead=el("div",null,{className:"shop-reviews-head"});
  reviewsHead.append(
    el("p","Reseñas de ejemplo",{className:"eyebrow"}),
    el("h3","Opiniones de clientes",{className:"shop-reviews-title"})
  );
  const reviewsGrid=el("div",null,{className:"shop-reviews-grid"});
  c.resenas.forEach(([autor,comentario])=>{
    const card=el("blockquote",null,{className:"shop-review-card"});
    const content=el("div",null,{className:"shop-review-content"});
    const stars=el("div","★★★★★",{className:"shop-review-stars"});
    stars.setAttribute("aria-hidden","true");
    content.append(stars,el("p","“"+comentario+"”",{className:"shop-review-text"}));
    card.append(content,el("footer",autor,{className:"shop-review-author"}));
    reviewsGrid.append(card);
  });
  reviews.append(reviewsHead,reviewsGrid);
  $("#ubicacion").append(reviews);
  const maps=$('.visit-actions a[href*="google.com"]');maps.href=c.maps;
  const waze=link("Abrir en Waze",c.waze);waze.className="btn-secondary";
  $(".visit-actions").append(waze);
  const days=new Intl.DateTimeFormat("es-VE",{timeZone:"America/Caracas",weekday:"long",hour:"2-digit",minute:"2-digit",hourCycle:"h23"});
  function updateHours(){
    const parts=Object.fromEntries(days.formatToParts(new Date()).map(p=>[p.type,p.value]));
    const hours=c.horario[parts.weekday], time=parts.hour+":"+parts.minute;
    const open=hours && time>=hours[0] && time<hours[1];
    $("#status-headline").textContent=open?"Abierto":"Cerrado";
    $("#status-detail").textContent=hours?"Hoy: "+hours.join(" – "):"Hoy no laboramos";
    $("#schedule-status .service-dot").classList.toggle("is-closed",!open);
  }
  const badge=$("#schedule-status");
  badge.setAttribute("role","button");badge.tabIndex=0;badge.setAttribute("aria-haspopup","dialog");badge.setAttribute("aria-expanded","false");
  function showHours(){
    badge.setAttribute("aria-expanded","true");
    const body=panel("Horario semanal · Venezuela","horario");
    const today=Object.fromEntries(days.formatToParts(new Date()).map(p=>[p.type,p.value])).weekday;
    for(const [dia,h] of Object.entries(c.horario)){
      const row=el("p",dia+": "+(h?h.join(" – "):"Cerrado"));
      if(dia===today) row.classList.add("is-today");
      body.append(row);
    }
  }
  dialog.addEventListener("close",()=>badge.setAttribute("aria-expanded","false"));
  badge.onclick=showHours;badge.onkeydown=e=>{if(e.key==="Enter"||e.key===" "){e.preventDefault();showHours();}};
  updateHours();setInterval(updateHours,30000);
  // La sesión de administración dura únicamente mientras su diálogo esté abierto.
  function login(){
    const body=panel("Administración","pin"),form=el("form");
    const pin=el("input",null,{type:"password",required:true,inputMode:"numeric",autocomplete:"off",placeholder:"Ingresa el PIN"});
    const error=el("p");error.setAttribute("role","alert");
    form.append(label("PIN",pin),el("button","Entrar",{type:"submit"}),error);
    form.onsubmit=e=>{e.preventDefault();if(pin.value===c.pinDemo)admin();else{error.textContent="PIN incorrecto.";pin.select();}};
    body.append(form);pin.focus();
  }
  function admin(){
    const body=panel("Administrar la demo","admin"),form=el("form"),draft=structuredClone(ajustes);
    function money(parent,title,object,key,min=0){
      const n=el("input",null,{type:"number",step:"0.01",min:String(min),max:"1000000",required:true,value:String(object[key])});
      n.oninput=()=>{object[key]=n.valueAsNumber;};parent.append(label(title,n));
    }
    money(form,"Tasa del día (Bs. por USD)",draft,"tasaCambio",0.01);
    const products=fieldset("Precios y disponibilidad");
    for(const p of c.productos){
      const entry=draft.productos[p.id], row=fieldset(p.nombre);
      row.className="shop-admin-row";
      money(row,"Precio USD",entry,"precio");const on=el("input",null,{type:"checkbox",checked:entry.disponible});
      on.onchange=()=>{entry.disponible=on.checked;};row.append(label("Disponible",on));products.append(row);
    }
    const zones=fieldset("Tarifas de delivery en USD");
    zones.className="shop-admin-zones";
    for(const z of Object.keys(c.zonas))money(zones,z,draft.zonas,z);
    const status=el("p");status.setAttribute("role","status");
    form.append(products,zones,el("button","Guardar cambios",{type:"submit"}),status);
    form.onsubmit=e=>{
      e.preventDefault();
      try{o.save(draft);ajustes=draft;refresh();status.textContent="Cambios guardados.";}
      catch{status.textContent="No se pudo guardar. Revisa los importes y el almacenamiento del navegador.";}
    };
    body.append(form);
  }
  $(".footer-links").append(action("Administración",login));
  window.addEventListener("storage",e=>{
    if(e.key!==o.key && e.key!==null)return;
    ajustes=o.load();refresh();
    if(view==="carrito")showCart();else if(view==="producto"||view==="admin")dialog.close();
  });
  refresh();
})();
