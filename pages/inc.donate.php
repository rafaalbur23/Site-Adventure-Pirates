<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Mall Points Shop — Premium Donate</title>
<style>
:root{
  --bg:#002b47;
  --accent:#0077cc;
  --accent-dark:#003b70;
  --card-grad: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(215,236,255,0.97));
  --shadow: 0 10px 30px rgba(0,0,0,0.45);
  --gold:#ffc439;
  --paypal-blue:#003087;
  --pix:#32bcad;
  --duration:420ms;
}
body{background:var(--bg); font-family:Arial,sans-serif; color:white; margin:0; padding:30px;}
.donate-container{max-width:1100px;margin:0 auto;text-align:center;}
.package-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:24px;margin-top:18px;}
.package-box{background:var(--card-grad);border-radius:18px;padding:18px;color:#001b2f;box-shadow:var(--shadow);transition:transform var(--duration),box-shadow var(--duration);min-height:160px;display:flex;flex-direction:column;justify-content:space-between;opacity:0;transform:translateY(18px) scale(.995);}
.package-box.enter{opacity:1;transform:translateY(0) scale(1);transition:transform 520ms,opacity 520ms;}
.package-box:hover{transform:translateY(-8px) scale(1.01);box-shadow:0 22px 50px rgba(0,0,0,0.55);}
.package-title{font-size:18px;font-weight:800;color:var(--accent-dark);margin-bottom:6px;}
.price-text{font-size:14px;font-weight:700;color:#062033;margin-bottom:10px;}
.btn-area{display:flex;gap:8px;margin-top:8px;flex-wrap:wrap;justify-content:center;}
.pay-btn{padding:10px 12px;border-radius:10px;border:0;cursor:pointer;font-weight:800;display:inline-flex;gap:8px;align-items:center;justify-content:center;min-width:110px;transition:transform 180ms,box-shadow 180ms;box-shadow:0 6px 20px rgba(0,0,0,0.15);}
.pay-btn:active{transform:translateY(2px);}
.pay-usd{background:var(--gold);color:#111;}
.pay-eur{background:#009cde;color:white;}
.pay-brl{background:var(--paypal-blue);color:white;}
.pix-btn{background:var(--pix);color:white;font-weight:900;padding:10px 14px;}
.btn-icon{width:18px;height:18px;display:inline-block;vertical-align:middle;}
.terms-box{margin-top:18px;padding:12px;background:rgba(255,255,255,0.06);color:#fff;border-radius:10px;display:inline-flex;gap:10px;align-items:center;border:1px solid rgba(255,255,255,0.04);}
.terms-pix{margin-top:12px; flex-direction:column; text-align:left; background:rgba(255,255,255,0.08); padding:12px;}
.terms-pix a{color:#32bcad;}
#popup-alert{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:2000;align-items:center;justify-content:center;}
.popup-content{background:white;padding:18px;width:320px;border-radius:10px;text-align:center;color:#05212f;box-shadow:0 12px 30px rgba(0,0,0,0.45);}
.popup-content button{margin-top:12px;padding:8px 14px;border-radius:8px;border:0;background:var(--accent);color:white;cursor:pointer;font-weight:700;}
</style>
</head>
<body>

<div class="donate-container">
  <h1 style="color:#7fc9ff;margin-bottom:18px;">Mall Points Shop</h1>

  <div class="package-grid" id="grid">

    <!-- 60 Points -->
    <div class="package-box" data-delay="0">
      <div>
        <div class="package-title">60 Mall Points</div>
        <div class="price-text">BRL R$ 30.30 • USD $5.55 • EUR €4.80</div>
      </div>
      <div class="btn-area">
        <button class="pay-btn pay-usd" onclick="paypal('5.55','60 Mall Points','USD')">PayPal USD</button>
        <button class="pay-btn pay-eur" onclick="paypal('4.80','60 Mall Points','EUR')">PayPal EUR</button>
        <button class="pay-btn pix-btn" onclick="openInfinitePay('60+Mall+Points',3030)">PIX / Cartão de Crédito</button>
      </div>
    </div>

    <!-- 300 Points -->
    <div class="package-box" data-delay="120">
      <div>
        <div class="package-title">300 Mall Points</div>
        <div class="price-text">BRL R$ 60.60 • USD $11.10 • EUR €9.60</div>
      </div>
      <div class="btn-area">
        <button class="pay-btn pay-usd" onclick="paypal('11.10','300 Mall Points','USD')">PayPal USD</button>
        <button class="pay-btn pay-eur" onclick="paypal('9.60','300 Mall Points','EUR')">PayPal EUR</button>
        <button class="pay-btn pay-brl" onclick="paypal('60.60','300 Mall Points','BRL')">PayPal BRL</button>
        <button class="pay-btn pix-btn" onclick="openInfinitePay('300+Mall+Points',6060)">PIX / Cartão de Crédito</button>
      </div>
    </div>

    <!-- 700 Points -->
    <div class="package-box" data-delay="240">
      <div>
        <div class="package-title">700 Mall Points</div>
        <div class="price-text">BRL R$ 121.21 • USD $22.20 • EUR €19.15</div>
      </div>
      <div class="btn-area">
        <button class="pay-btn pay-usd" onclick="paypal('22.20','700 Mall Points','USD')">PayPal USD</button>
        <button class="pay-btn pay-eur" onclick="paypal('19.15','700 Mall Points','EUR')">PayPal EUR</button>
        <button class="pay-btn pay-brl" onclick="paypal('121.21','700 Mall Points','BRL')">PayPal BRL</button>
        <button class="pay-btn pix-btn" onclick="openInfinitePay('700+Mall+Points',12121)">PIX / Cartão de Crédito</button>
      </div>
    </div>

    <!-- 1500 Points -->
    <div class="package-box" data-delay="360">
      <div>
        <div class="package-title">1500 Mall Points</div>
        <div class="price-text">BRL R$ 242.42 • USD $44.40 • EUR €38.30</div>
      </div>
      <div class="btn-area">
        <button class="pay-btn pay-usd" onclick="paypal('44.40','1500 Mall Points','USD')">PayPal USD</button>
        <button class="pay-btn pay-eur" onclick="paypal('38.30','1500 Mall Points','EUR')">PayPal EUR</button>
        <button class="pay-btn pay-brl" onclick="paypal('242.42','1500 Mall Points','BRL')">PayPal BRL</button>
        <button class="pay-btn pix-btn" onclick="openInfinitePay('1500+Mall+Points',24242)">PIX / Cartão de Crédito</button>
      </div>
    </div>

    <!-- 4000 Points -->
    <div class="package-box" data-delay="480">
      <div>
        <div class="package-title">4000 Mall Points</div>
        <div class="price-text">BRL R$ 606.06 • USD $111.00 • EUR €95.70</div>
      </div>
      <div class="btn-area">
        <button class="pay-btn pay-usd" onclick="paypal('111.00','4000 Mall Points','USD')">PayPal USD</button>
        <button class="pay-btn pay-eur" onclick="paypal('95.70','4000 Mall Points','EUR')">PayPal EUR</button>
        <button class="pay-btn pay-brl" onclick="paypal('606.06','4000 Mall Points','BRL')">PayPal BRL</button>
        <button class="pay-btn pix-btn" onclick="openInfinitePay('4000+Mall+Points',60606)">PIX / Cartão de Crédito</button>
      </div>
    </div>

    <!-- 10000 Points -->
    <div class="package-box" data-delay="600">
      <div>
        <div class="package-title">10000 Mall Points</div>
        <div class="price-text">BRL R$ 1515.15 • USD $277.50 • EUR €239.20</div>
      </div>
      <div class="btn-area">
        <button class="pay-btn pay-usd" onclick="paypal('277.50','10000 Mall Points','USD')">PayPal USD</button>
        <button class="pay-btn pay-eur" onclick="paypal('239.20','10000 Mall Points','EUR')">PayPal EUR</button>
        <button class="pay-btn pay-brl" onclick="paypal('1515.15','10000 Mall Points','BRL')">PayPal BRL</button>
        <button class="pay-btn pix-btn" onclick="openInfinitePay('10000+Mall+Points',151515)">PIX / Cartão de Crédito</button>
      </div>
    </div>

    <!-- 25000 Points -->
    <div class="package-box" data-delay="720">
      <div>
        <div class="package-title">25000 Mall Points</div>
        <div class="price-text">BRL R$ 3030.30 • USD $555.00 • EUR €478.40</div>
      </div>
      <div class="btn-area">
        <button class="pay-btn pay-usd" onclick="paypal('555.00','25000 Mall Points','USD')">PayPal USD</button>
        <button class="pay-btn pay-eur" onclick="paypal('478.40','25000 Mall Points','EUR')">PayPal EUR</button>
        <button class="pay-btn pay-brl" onclick="paypal('3030.30','25000 Mall Points','BRL')">PayPal BRL</button>
        <button class="pay-btn pix-btn" onclick="openInfinitePay('25000+Mall+Points',303030)">PIX / Cartão de Crédito</button>
      </div>
    </div>

    <!-- 50000 Points -->
    <div class="package-box" data-delay="840">
      <div>
        <div class="package-title">50000 Mall Points</div>
        <div class="price-text">BRL R$ 6060.60 • USD $1110.00 • EUR €956.80</div>
      </div>
      <div class="btn-area">
        <button class="pay-btn pay-usd" onclick="paypal('1110.00','50000 Mall Points','USD')">PayPal USD</button>
        <button class="pay-btn pay-eur" onclick="paypal('956.80','50000 Mall Points','EUR')">PayPal EUR</button>
        <button class="pay-btn pay-brl" onclick="paypal('6060.60','50000 Mall Points','BRL')">PayPal BRL</button>
        <button class="pay-btn pix-btn" onclick="openInfinitePay('50000+Mall+Points',606060)">PIX / Cartão de Crédito</button>
      </div>
    </div>

  </div>

  <div class="terms-box">
    <input type="checkbox" id="termsCheck">
    <label for="termsCheck" style="cursor:pointer;">I accept the Terms of Donation</label>
  </div>

  <div class="terms-box terms-pix">
    <div style="font-weight:700; color:#ffc439;">PIX / Cartão de Crédito (InfinitePay):</div>
    <div style="font-size:13px; line-height:1.4;">
      Após concluir o pagamento via PIX ou Cartão de Crédito (InfinitePay), envie o comprovante para:<br>
      <b>Email:</b> rynorustand@gmail.com<br>
      <b>Discord:</b> <a href="https://discord.gg/prgRWDSEy8" target="_blank">https://discord.gg/prgRWDSEy8</a>
    </div>
  </div>

</div>

<!-- POPUP TERMS ALERT -->
<div id="popup-alert" role="dialog" aria-modal="true" aria-hidden="true">
  <div class="popup-content">
    <h3>You must accept the Terms to continue.</h3>
    <button onclick="closePopup()">OK</button>
  </div>
</div>

<!-- TERMS OF AGREEMENT -->
<div class="terms-container" style="margin-top:18px; padding:18px; background:rgba(255,255,255,0.06); border-radius:12px; color:#fff; text-align:left; font-size:14px; line-height:1.5; box-shadow:0 6px 20px rgba(0,0,0,0.15); max-width:1100px; margin-left:auto; margin-right:auto;">
  <div class="terms-title" style="font-weight:700; color:#ffc439; margin-bottom:10px;">Terms of Agreement</div>
  <ul style="padding-left:20px; margin:0;">
    <li>All donations are final and <b>non-refundable</b>.</li>
    <li>Any dispute or chargeback will result in a <b>permanent ban</b>.</li>
    <li>Donations do <b>not</b> provide immunity from server rules.</li>
    <li>Rewards are <b>gifts</b> for supporting the server.</li>
    <li>You confirm you own the PayPal or PIX/InfinitePay account used.</li>
    <li>Staff is not obligated to replace/refund lost items.</li>
    <li>Delivery may take up to <b>24 hours</b>.</li>
    <li>Send your receipt to:<br>
        <b>Email:</b> rynorustand@gmail.com<br>
        <b>Discord:</b> <a href="https://discord.gg/prgRWDSEy8" target="_blank" style="color:#32bcad;">https://discord.gg/prgRWDSEy8</a>
    </li>
  </ul>
</div>

<script>
function requireTerms() {
  const checked = document.getElementById("termsCheck").checked;
  if (!checked) {
    const pop = document.getElementById('popup-alert');
    pop.style.display='flex';
    pop.setAttribute('aria-hidden','false');
    return false;
  }
  return true;
}

function closePopup(){
  document.getElementById('popup-alert').style.display='none';
  document.getElementById('popup-alert').setAttribute('aria-hidden','true');
}

function paypal(amount,item,currency){
  if(!requireTerms()) return;
  const email=encodeURIComponent("rynorustand@gmail.com");
  const url=`https://www.paypal.com/cgi-bin/webscr?cmd=_xclick&business=${email}&item_name=${encodeURIComponent(item)}&amount=${encodeURIComponent(amount)}&currency_code=${encodeURIComponent(currency)}`;
  window.open(url,'_blank','noopener');
}

/* InfinitePay – abre checkout em nova aba */
function openInfinitePay(name, cents){
  if(!requireTerms()) return;
  // name exemplo: "60+Mall+Points"
  const url = 'https://checkout.infinitepay.io/everybody'
    + '?items=[{"name":"' + name + '","price":' + cents + ',"quantity":1}]'
    + '&redirect_url=https://pirateadventure.online/';
  window.open(url,'_blank','noopener');
}

/* entry animations */
document.addEventListener('DOMContentLoaded',()=>{
  const boxes=document.querySelectorAll('.package-box');
  const obs=new IntersectionObserver(entries=>{
    entries.forEach(ent=>{
      if(ent.isIntersecting){
        const el=ent.target;
        const delay=Number(el.getAttribute('data-delay')||0);
        setTimeout(()=> el.classList.add('enter'),delay);
        obs.unobserve(el);
      }
    });
  },{threshold:0.12});
  boxes.forEach(b=>obs.observe(b));
});
</script>

</body>
</html>
