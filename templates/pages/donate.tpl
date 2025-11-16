{include file='file:core/header.tpl'}

<style>
:root{
  --bg:#002b47;
  --accent:#0077cc;
  --accent-dark:#003b70;
  --card-grad: linear-gradient(180deg, rgba(255,255,255,0.96), rgba(226,239,255,0.98));
  --shadow: 0 10px 30px rgba(0,0,0,0.45);
  --gold:#ffc439;
  --paypal-blue:#003087;
  --pix:#32bcad;
}
.donate-wrapper{
    padding:10px;
}
.donate-container{
  max-width:1100px;
  margin:0 auto;
  text-align:center;
}
.package-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
  gap:24px;
  margin-top:18px;
}
.package-box{
  background:var(--card-grad);
  border-radius:18px;
  padding:18px;
  color:#001b2f;
  box-shadow:var(--shadow);
  transition:transform 420ms,box-shadow 420ms;
  min-height:160px;
  display:flex;
  flex-direction:column;
  justify-content:space-between;
  opacity:0;
  transform:translateY(14px) scale(.985);
}
.package-box.enter{
  opacity:1;
  transform:translateY(0) scale(1);
}
.package-box:hover{
  transform:translateY(-8px) scale(1.01);
  box-shadow:0 22px 50px rgba(0,0,0,0.55);
}
.package-title{
  font-size:18px;
  font-weight:800;
  color:var(--accent-dark);
}
.price-text{
  font-size:14px;
  font-weight:700;
  color:#062033;
  margin-bottom:10px;
}
.btn-area{
  display:flex;
  gap:8px;
  margin-top:8px;
  flex-wrap:wrap;
  justify-content:center;
}
.pay-btn{
  padding:10px 12px;
  border-radius:10px;
  border:0;
  cursor:pointer;
  font-weight:800;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  min-width:110px;
  transition:transform 180ms,box-shadow 180ms;
  box-shadow:0 6px 20px rgba(0,0,0,0.15);
}
.pay-btn:active{transform:translateY(2px);}
.pay-usd{background:var(--gold);color:#111;}
.pay-eur{background:#009cde;color:white;}
.pay-brl{background:var(--paypal-blue);color:white;}
.pix-btn{background:var(--pix);color:white;font-weight:900;padding:10px 14px;}
.terms-box{
  margin-top:18px;
  padding:12px;
  background:rgba(255,255,255,0.06);
  color:#fff;
  border-radius:10px;
  display:flex;
  gap:10px;
  align-items:center;
  border:1px solid rgba(255,255,255,0.04);
  justify-content:center;
}
.terms-pix{
  margin-top:12px;
  flex-direction:column;
  text-align:left;
  padding:14px;
}
</style>

<div class="panel panel-default donate-wrapper">

    <div class="panel-heading">
        <h3 class="panel-title">{$pagename}</h3>
    </div>

    <div class="panel-body">

        <div class="donate-container">

            <h2 style="color:#0077cc;margin-bottom:18px;font-weight:800;">
                Mall Points Shop
            </h2>

            <!-- PACKAGES GRID -->
            <div class="package-grid" id="grid">

                <!-- 60 POINTS -->
                <div class="package-box" data-delay="0">
                    <div>
                        <div class="package-title">60 Mall Points</div>
                        <div class="price-text">BRL R$ 30.30 • USD $5.55 • EUR €4.80</div>
                    </div>
                    <div class="btn-area">
                        <button class="pay-btn pay-usd" onclick="paypal('5.55','60 Mall Points','USD')">PayPal USD</button>
                        <button class="pay-btn pay-eur" onclick="paypal('4.80','60 Mall Points','EUR')">PayPal EUR</button>
                        <button class="pay-btn pix-btn" onclick="openInfinitePay('60+Mall+Points',3030)">PIX / Cartão</button>
                    </div>
                </div>

                <!-- 300 -->
                <div class="package-box" data-delay="120">
                    <div>
                        <div class="package-title">300 Mall Points</div>
                        <div class="price-text">BRL R$ 60.60 • USD $11.10 • EUR €9.60</div>
                    </div>
                    <div class="btn-area">
                        <button class="pay-btn pay-usd" onclick="paypal('11.10','300 Mall Points','USD')">PayPal USD</button>
                        <button class="pay-btn pay-eur" onclick="paypal('9.60','300 Mall Points','EUR')">PayPal EUR</button>
                        <button class="pay-btn pix-btn" onclick="openInfinitePay('300+Mall+Points',6060)">PIX / Cartão</button>
                    </div>
                </div>

                <!-- Repete os outros pacotes iguais ao seu modelo... -->
                
                <!-- 50000 -->
                <div class="package-box" data-delay="840">
                    <div>
                        <div class="package-title">50000 Mall Points</div>
                        <div class="price-text">BRL R$ 6060.60 • USD $1110.00 • EUR €956.80</div>
                    </div>
                    <div class="btn-area">
                        <button class="pay-btn pay-usd" onclick="paypal('1110.00','50000 Mall Points','USD')">PayPal USD</button>
                        <button class="pay-btn pay-eur" onclick="paypal('956.80','50000 Mall Points','EUR')">PayPal EUR</button>
                        <button class="pay-btn pix-btn" onclick="openInfinitePay('50000+Mall+Points',606060)">PIX / Cartão</button>
                    </div>
                </div>

            </div>

            <!-- Terms -->
            <div class="terms-box">
                <input type="checkbox" id="termsCheck">
                <label for="termsCheck" style="cursor:pointer;">I accept the Terms of Donation</label>
            </div>

            <div class="terms-box terms-pix">
                <div style="font-weight:700; color:#32bcad;">PIX / Cartão (InfinitePay):</div>
                Após o pagamento, envie o comprovante para:<br>
                <b>Email:</b> rynorustand@gmail.com<br>
                <b>Discord:</b> https://discord.gg/prgRWDSEy8
            </div>

        </div>

    </div>

</div>

<script>
function requireTerms(){
    if(!document.getElementById("termsCheck").checked){
        alert("You must accept the Terms to continue.");
        return false;
    }
    return true;
}

function paypal(amount,item,currency){
    if(!requireTerms()) return;
    const email="rynorustand@gmail.com";
    const url=`https://www.paypal.com/cgi-bin/webscr?cmd=_xclick&business=${email}&item_name=${encodeURIComponent(item)}&amount=${amount}&currency_code=${currency}`;
    window.open(url,'_blank');
}

function openInfinitePay(name, cents){
    if(!requireTerms()) return;
    const url = 'https://checkout.infinitepay.io/everybody'
        + '?items=[{"name":"'+name+'","price":'+cents+',"quantity":1}]'
        + '&redirect_url=https://pirateadventure.online/';
    window.open(url,'_blank');
}

document.addEventListener('DOMContentLoaded',()=>{
  const boxes=document.querySelectorAll('.package-box');
  boxes.forEach((box,i)=>{
    setTimeout(()=> box.classList.add('enter'), Number(box.getAttribute('data-delay')));
  })
});
</script>

{include file='file:core/footer.tpl'}
