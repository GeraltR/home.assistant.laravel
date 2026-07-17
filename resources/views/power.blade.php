<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#1a1a2e;font-family:sans-serif}
.lbl{font-size:11px;font-weight:600;fill:#fff;text-anchor:middle}
.sublbl{font-size:10px;fill:#aaa;text-anchor:middle}
.node-pv rect{fill:#0F6E56;stroke:#1D9E75;stroke-width:1.5}
.node-bat rect{fill:#0C447C;stroke:#378ADD;stroke-width:1.5}
.node-grid rect{fill:#444441;stroke:#888780;stroke-width:1.5}
.node-hub ellipse{fill:#3C3489;stroke:#7F77DD;stroke-width:1.5}
.node-home rect{fill:#185FA5;stroke:#378ADD;stroke-width:1.5}
.node-ev rect{fill:#633806;stroke:#BA7517;stroke-width:1.5}
.node-export rect{fill:#27500A;stroke:#639922;stroke-width:1.5}
svg{width:100%;height:100vh}
</style>
</head>
<body>
<svg viewBox="0 0 680 300" id="esvg">
<defs>
  <marker id="ag" markerWidth="7" markerHeight="7" markerUnits="userSpaceOnUse" refX="5" refY="3" orient="auto">
    <path d="M0,0 L0,6 L7,3z" fill="#1D9E75"/>
  </marker>

  <marker id="ab" markerWidth="7" markerHeight="7" markerUnits="userSpaceOnUse" refX="5" refY="3" orient="auto">
    <path d="M0,0 L0,6 L7,3z" fill="#378ADD"/>
  </marker>

  <marker id="aa" markerWidth="7" markerHeight="7" markerUnits="userSpaceOnUse" refX="5" refY="3" orient="auto">
    <path d="M0,0 L0,6 L7,3z" fill="#BA7517"/>
  </marker>

  <marker id="ar" markerWidth="7" markerHeight="7" markerUnits="userSpaceOnUse" refX="5" refY="3" orient="auto">
    <path d="M0,0 L0,6 L7,3z" fill="#E24B4A"/>
  </marker>

  <marker id="agr" markerWidth="7" markerHeight="7" markerUnits="userSpaceOnUse" refX="5" refY="3" orient="auto">
    <path d="M0,0 L0,6 L7,3z" fill="#888780"/>
  </marker>

  <marker id="age" markerWidth="7" markerHeight="7" markerUnits="userSpaceOnUse" refX="5" refY="3" orient="auto">
    <path d="M0,0 L0,6 L7,3z" fill="#639922"/>
  </marker>
</defs>
<g id="paths-g"></g>
<g id="dots-g"></g>

<g class="node-pv">
    <rect x="10" y="105" width="88" height="56" rx="7"/>
    <text x="54" y="127" class="lbl">&#9728; PV</text>
    <text x="54" y="143" class="lbl" id="v-pv">--</text>
    <text x="54" y="155" class="sublbl"></text>
</g>
<g class="node-grid">
  <rect x="10" y="22" width="88" height="52" rx="7"/>
  <text x="54" y="44" class="lbl">&#9889; Siec</text>
  <text x="54" y="60" class="lbl" id="v-grid">-- W</text>
  <text x="54" y="70" class="sublbl"></text>
</g>
<g class="node-bat">
  <rect x="10" y="218" width="88" height="68" rx="7"/>
  <text x="54" y="236" class="lbl">&#128267; Bat.</text>
  <text x="54" y="250" class="lbl" id="v-soc">--%</text>
  <text x="54" y="270" class="sublbl" id="v-bat-flow">-- kW</text>
</g>
<g class="node-hub">
  <ellipse cx="340" cy="155" rx="36" ry="28"/>
  <text x="340" y="151" class="lbl">Sofar</text>
  <text x="340" y="164" class="sublbl">inverter</text>
</g>
<g class="node-home">
  <rect x="558" y="88" width="96" height="52" rx="7"/>
  <text x="606" y="110" class="lbl">&#127968; Dom</text>
  <text x="606" y="126" class="lbl" id="v-home">--</text>
  <text x="606" y="136" class="sublbl"></text>
</g>
<g class="node-ev">
  <rect x="558" y="182" width="96" height="52" rx="7"/>
  <text x="606" y="204" class="lbl">&#128663; EV</text>
  <text x="606" y="220" class="lbl" id="v-ev">-- kW</text>
  <text x="606" y="230" class="sublbl"></text>
</g>
</svg>

<script>
function loadAll() {
  fetch('/api/power')
    .then(function(r){ return r.json(); })
    .then(render)
    .catch(function(){});
}


function lineWidth(power){
    return Math.min(8, Math.max(1.5, power/4));
}

function render(v) {
  var txt = 'bezczynna';
  if (v.bat > 0.1)
    txt = '↓ ' + v.bat.toFixed(1) + ' kW';
  if (v.bat < -0.1)
    txt = '↑ ' + Math.abs(v.bat).toFixed(1) + ' kW';

  var grid = v.siec / 1000;

  document.getElementById('v-pv').textContent   = v.pv.toFixed(1) + ' kW';
  document.getElementById('v-soc').textContent  = v.soc.toFixed(0)+'%';
  document.getElementById('v-home').textContent = v.dom.toFixed(1) + ' kW';
  document.getElementById('v-ev').textContent   = v.ev.toFixed(1) + ' kW';
  document.getElementById('v-grid').textContent = v.siec.toFixed(0) + ' W';
  document.getElementById('v-bat-flow').textContent = txt;


  var pg=document.getElementById('paths-g');
  var dg=document.getElementById('dots-g');
  pg.innerHTML=''; dg.innerHTML='';

  function mkpath(d,color,w,marker){
    var p=document.createElementNS('http://www.w3.org/2000/svg','path');
    p.setAttribute('d',d); p.setAttribute('stroke',color);
    p.setAttribute('stroke-width',w||2); p.setAttribute('fill','none');
    p.setAttribute('stroke-linecap','round');
    if(marker) p.setAttribute('marker-end','url(#'+marker+')');
    pg.appendChild(p); return p;
  }
  function mkdot(pathEl,color,dur,off){
    var len=pathEl.getTotalLength();
    var c=document.createElementNS('http://www.w3.org/2000/svg','circle');
    c.setAttribute('r','5'); c.setAttribute('fill',color); c.setAttribute('opacity','0.9');
    dg.appendChild(c);
    var start=null;
    (function step(ts){
      if(!start) start=ts-(off||0)*dur;
      var t=((ts-start)%dur)/dur;
      var pt=pathEl.getPointAtLength(t*len);
      c.setAttribute('cx',pt.x); c.setAttribute('cy',pt.y);
      if(c.isConnected) requestAnimationFrame(step);
    })(0);
  }

  var paths=[];
  if(v.pv>0.05)       paths.push({p:mkpath('M98,133 C200,133 240,155 304,155','#1D9E75',lineWidth(Math.abs(v.pv)),'ag'),c:'#1D9E75',d:1800});
  if(grid<-0.05) paths.push({p:mkpath('M98,48 C200,48 250,130 304,148','#888780',lineWidth(Math.abs(grid)),'agr'),c:'#888780',d:2200});
  if(grid>0.05)  paths.push({p:mkpath('M304,148 C250,130 200,48 98,48','#639922',lineWidth(grid),'age'),c:'#639922',d:2200});
  if(v.bat<-0.05)      paths.push({p:mkpath('M98,245 C200,245 250,175 304,162','#378ADD',lineWidth(Math.abs(v.bat)),'ab'),c:'#378ADD',d:2000});
  if(v.bat>0.05)       paths.push({p:mkpath('M304,162 C250,175 200,245 98,245','#E24B4A',lineWidth(v.bat),'ar'),c:'#E24B4A',d:2000});
  if(v.dom>0.05)      paths.push({p:mkpath('M376,148 C460,140 500,114 558,114','#378ADD',lineWidth(v.dom),'ab'),c:'#378ADD',d:1900});
  if(v.ev>0.05)       paths.push({p:mkpath('M376,162 C460,170 500,208 558,208','#BA7517',lineWidth(v.ev),'aa'),c:'#BA7517',d:2100});

  setTimeout(function(){
    paths.forEach(function(x){
      for(var j=0;j<3;j++) mkdot(x.p,x.c,x.d,j/3);
    });
  },200);
}

loadAll();
setInterval(loadAll, 30000);
</script>
</body>
</html>
