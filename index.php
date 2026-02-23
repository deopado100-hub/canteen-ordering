<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sumulong Memorial High School</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<!-- CSS -->
<style>

:root{
  --bg:#f8f9fc;
  --primary:#1e3a8a;
  --primary-light:#3b82f6;
  --accent:#f59e0b;
  --accent-hover:#d97706;
  --success:#10b981;
  --danger:#ef4444;
  --muted:#64748b;
  --card-bg:#ffffff;
  --border:#e2e8f0;
  --shadow:0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
  --shadow-lg:0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
  --max-width:1200px;
  --radius:16px;
  --radius-sm:12px;
}

*{
  box-sizing:border-box;
  margin:0;
  padding:0;
}

html,body{
  height:100%;
  scroll-behavior:smooth;
}

body{
  font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  background: linear-gradient(135deg, #912b19 0%, #942626 100%);
  color:var(--primary);
  -webkit-font-smoothing:antialiased;
  -moz-osx-font-smoothing:grayscale;
  line-height:1.6;
}

/* Background with school logo placeholder */
#bg {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: linear-gradient(135deg, #912b19 0%, #fdfdfd 100%);
  opacity: 0.03;
  z-index: -1;
  pointer-events: none;
}

/* Navbar */
.navbar{
  position: sticky;
  top: 0;
  z-index: 1000;
  background: linear-gradient(135deg, #912b19 0%, #942626 100%);
  padding: 0 20px;
  box-shadow: var(--shadow);
}

#cooldownPopup {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.7);
  backdrop-filter: blur(4px);
  display: none;
  align-items: center;
  justify-content: center;
  z-index: 10011;
  padding: 20px;
}
#cooldownPopup .popup-box {
  background: white;
  padding: 40px 30px;
  border-radius: var(--radius);
  max-width: 420px;
  width: 100%;
  text-align: center;
  box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
  animation: popupSlide 0.3s ease;
}
#cooldownPopup h2 {
  color: var(--primary);
  margin-bottom: 18px;
  font-size: 1.3rem;
}
#cooldownPopup p {
  color: var(--muted);
  margin-bottom: 10px;
  font-size: 1rem;
}
#cooldownPopupTimer {
  color: var(--danger);
  font-weight: 600;
  font-size: 1.1rem;
}
#cooldownPopupBtn {
  background: var(--primary);
  color: white;
  padding: 12px 32px;
  border-radius: var(--radius-sm);
  border: 0;
  margin-top: 10px;
  cursor: pointer;
  font-weight: 600;
  font-size: 16px;
  box-shadow: var(--shadow);
}
#cooldownPopupBtn:hover {
  background: var(--primary-light);
  transform: translateY(-2px);
  box-shadow: var(--shadow-lg);
}



.navdiv{
  display: flex;
  align-items: center;
  justify-content: space-between;
  max-width: var(--max-width);
  margin: 0 auto;
  height: 70px;
}

.logo a{
  font-size: 28px;
  font-weight: 700;
  color: white;
  text-decoration: none;
  letter-spacing: 0.5px;
  transition: transform 0.3s ease;
  display: inline-block;
}

.logo a:hover{
  transform: scale(1.05);
}

.navbar ul{
  list-style: none;
  display: flex;
  align-items: center;
  gap: 15px;
}

.navbar button{
  background: rgba(255,255,255,0.2);
  backdrop-filter: blur(10px);
  border: 2px solid rgba(255,255,255,0.3);
  border-radius: var(--radius-sm);
  padding: 10px 24px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.navbar button a{
  color: white;
  font-weight: 600;
  font-size: 15px;
  text-decoration: none;
}

.navbar button:hover{
  background: rgba(255,255,255,0.3);
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Container */
.container{
  max-width: var(--max-width);
  margin: 30px auto 100px;
  padding: 0 20px;
  padding-bottom: 160px; /* SPACE FOR FOOTER BUTTONS */
}


/* Stylish Header Section */
.header-section {
  background: linear-gradient(135deg, #f56d63 0%, #2e0000 100%);
  border-radius: 24px;
  padding: 60px 40px;
  margin-bottom: 40px;
  box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3);
  position: relative;
  overflow: hidden;
  text-align: center;
}

/* Animated gradient background */
.header-section::before {
  content: "";
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
  animation: rotate 20s linear infinite;
}

@keyframes rotate {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Decorative circles */

.header-section::after {
  content: "";
  position: absolute;
  top: 20px;
  right: 20px;
  width: 150px;
  height: 150px;
  background: rgba(255,255,255,0.1);
  border-radius: 50%;
  animation: float 6s ease-in-out infinite;
  /* Add logo as background image */
  background-image: url('smhs.png');
  background-size: 70% auto;
  background-repeat: no-repeat;
  background-position: center;
  /* Layer logo over the semi-transparent circle */
}

@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-20px); }
}

.header-content {
  position: relative;
  z-index: 2;
}

/* Logo/Watermark */
.header-logo {
  width: 120px;
  height: 120px;
  margin: 0 auto 20px;
  background-image: url('621016279_1813854432658814_9221359525256876307_n.jpg');
  background-size: contain;
  background-repeat: no-repeat;
  background-position: center;
  filter: brightness(0) invert(1);
  opacity: 0.9;
  animation: pulse 3s ease-in-out infinite;
}

@keyframes pulse {
  0%, 100% { transform: scale(1); opacity: 0.9; }
  50% { transform: scale(1.05); opacity: 1; }
}

.header-section h1 {
  font-size: 3rem;
  font-weight: 800;
  color: white;
  margin-bottom: 16px;
  line-height: 1.2;
  text-shadow: 0 4px 12px rgba(0,0,0,0.2);
  letter-spacing: -0.5px;
  animation: fadeInUp 0.8s ease;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.header-section .subtitle {
  font-size: 1.5rem;
  color: rgba(255,255,255,0.95);
  font-weight: 500;
  margin-bottom: 0;
  text-shadow: 0 2px 8px rgba(0,0,0,0.15);
  animation: fadeInUp 0.8s ease 0.2s both;
}

/* Decorative line */
.header-divider {
  width: 100px;
  height: 4px;
  background: rgba(255,255,255,0.5);
  margin: 24px auto;
  border-radius: 2px;
  animation: expandWidth 1s ease 0.4s both;
}

@keyframes expandWidth {
  from { width: 0; }
  to { width: 100px; }
}

/* Two-column layout */
@media (min-width: 960px) {
  .container { 
    display: grid; 
    grid-template-columns: 1fr 380px; 
    gap: 30px; 
    align-items: start; 
  }
  #menuSection { grid-column: 1 / 2; }
  #cart { grid-column: 2 / 3; }
  .header-section {
    grid-column: 1 / -1;
  }
}

/* Search Bar */
.search-bar{
  display: flex;
  margin: 0 0 25px;
  border-radius: 50px;
  overflow: hidden;
  border: 2px solid var(--border);
  max-width: 600px;
  background: white;
  box-shadow: var(--shadow);
  transition: all 0.3s ease;
}

.search-bar:focus-within{
  border-color: var(--primary-light);
  box-shadow: 0 0 0 4px rgba(59,130,246,0.1);
}

.search-bar input{
  flex: 1;
  padding: 14px 20px;
  border: 0;
  font-size: 15px;
  outline: none;
  font-family: inherit;
}

.search-bar button{
  background: var(--primary);
  color: #fff;
  border: 0;
  padding: 0 24px;
  cursor: pointer;
  font-size: 18px;
  transition: background 0.3s ease;
}

.search-bar button:hover{
  background: var(--primary-light);
}

/* Filter Buttons */
.filter-scroll {
  display: flex;
  overflow-x: auto;
  gap: 12px;
  padding: 10px 0 25px;
  scroll-behavior: smooth;
  -ms-overflow-style: none;
  scrollbar-width: none;
}

.filter-scroll::-webkit-scrollbar {
  display: none;
}

.filter-scroll button {
  padding: 10px 24px;
  border-radius: 50px;
  border: 2px solid var(--border);
  cursor: pointer;
  font-weight: 600;
  background: white;
  color: var(--primary);
  transition: all 0.3s ease;
  white-space: nowrap;
  font-family: inherit;
  box-shadow: var(--shadow);
}

.filter-scroll button:hover {
  background: var(--primary);
  color: white;
  border-color: var(--primary);
  transform: translateY(-2px);
  box-shadow: var(--shadow-lg);
}

/* Menu Grid */
.menu-grid{
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 20px;
  margin-bottom: 40px;
}

@media (max-width: 900px) {
  .menu-grid {
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 12px;
  }
  .item img {
    height: 100px;
    padding: 6px;
  }
}

@media (max-width: 600px) {
  .menu-grid {
    grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
    gap: 8px;
  }
  .item img {
    height: 70px;
    padding: 4px;
  }
  .item .body {
    padding: 8px;
    gap: 4px;
  }
}

.item {
  transition: box-shadow 0.3s, transform 0.3s;
}
.item:active {
  box-shadow: 0 0 0 4px var(--accent-hover);
  transform: scale(0.98);
}
.item .meta button {
  font-size: 16px;
  padding: 10px 0;
  border-radius: 10px;
  transition: background 0.2s, color 0.2s;
}
.item .meta button:active {
  background: var(--accent-hover);
  color: #fff;
}
.item .meta button:focus {
  outline: 2px solid var(--accent-hover);
}
.item img {
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  border-radius: 12px;
}
.item .body {
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.item h4 {
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--primary);
  margin-bottom: 2px;
}
.item p {
  font-size: 0.92rem;
  color: var(--muted);
}
.item .meta {
  margin-top: auto;
  padding-top: 8px;
}
.item.soldout {
  opacity: 0.5;
  filter: grayscale(0.5);
}
.item.soldout button {
  background: var(--muted);
  cursor: not-allowed;
}
.item .meta button {
  box-shadow: 0 2px 8px rgba(245,158,11,0.12);
}
.item .meta button:active {
  box-shadow: 0 0 0 2px var(--accent-hover);
}
.item .meta button:focus {
  outline: 2px solid var(--accent-hover);
}
.item {
  animation: fadeInCard 0.5s;
}
@keyframes fadeInCard {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

.item{
  background: var(--card-bg);
  border-radius: var(--radius);
  border: 1px solid var(--border);
  overflow: hidden;
  display: flex;
  flex-direction: column;
  transition: all 0.3s ease;
  box-shadow: var(--shadow);
}

.item:hover{
  transform: translateY(-8px);
  box-shadow: var(--shadow-lg);
  border-color: var(--primary-light);
}

.item img{
  width: 100%;
  height: 160px;
  object-fit: contain;
  background: #fff;
  padding: 10px;
  border-radius: 12px;
  transition: transform 0.3s ease;
  display: block;
}

.item:hover img{
  transform: scale(1.05);
}

.item .body{
  padding: 16px;
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.item h4{
  font-size: 1.05rem;
  color: var(--primary);
  font-weight: 600;
  line-height: 1.3;
}

.item p{
  color: var(--muted);
  font-size: 0.95rem;
  margin: 0;
}

.item .meta{
  margin-top: auto;
  padding-top: 8px;
}

.item button{
  width: 100%;
  background: var(--accent);
  color: white;
  border: none;
  padding: 12px;
  border-radius: var(--radius-sm);
  cursor: pointer;
  font-weight: 600;
  font-size: 15px;
  font-family: inherit;
  transition: all 0.3s ease;
  box-shadow: 0 4px 6px rgba(245,158,11,0.2);
}

.item button:hover{
  background: var(--accent-hover);
  transform: translateY(-2px);
  box-shadow: 0 6px 12px rgba(245,158,11,0.3);
}

.item.soldout{
  opacity: 0.6;
  pointer-events: none;
}

.item.soldout button{
  background: var(--muted);
  cursor: not-allowed;
}

/* Horizontal scroll sections */
.horizontal-scroll{
  display: flex;
  gap: 16px;
  overflow-x: auto;
  padding: 10px 0 20px;
  scroll-behavior: smooth;
  -ms-overflow-style: none;
  scrollbar-width: none;
}

.horizontal-scroll::-webkit-scrollbar {
  display: none;
}

.horizontal-scroll .item{
  min-width: 180px;
  flex-shrink: 0;
}

/* Sectioned Menu */


/* Cart Sidebar */
#cart{
  background: var(--card-bg);
  border-radius: var(--radius);
  box-shadow: var(--shadow-lg);
  overflow: hidden;
  border: 1px solid var(--border);
}

@media (min-width: 960px) {
  #cart { 
    position: sticky; 
    top: 100px; 
    max-height: calc(100vh - 130px); 
    overflow-y: auto;
  }
}

#cartContent{
  padding: 24px;
  display: flex;
  flex-direction: column;
  gap: 16px;
}

#cartItems{
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.cart-card{
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 14px;
  border-radius: var(--radius-sm);
  background: #f8fafc;
  border: 1px solid var(--border);
  transition: all 0.3s ease;
}

.cart-card:hover{
  background: white;
  box-shadow: var(--shadow);
}

.cart-thumb img{
  width: 70px;
  height: 70px;
  object-fit: cover;
  border-radius: var(--radius-sm);
  border: 2px solid var(--border);
}

.cart-body{
  flex: 1;
  min-width: 0;
}

.cart-title{
  font-weight: 600;
  color: var(--primary);
  font-size: 0.95rem;
  margin-bottom: 4px;
}

.cart-meta{
  color: var(--muted);
  font-size: 0.85rem;
}

.cart-actions{
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 10px;
}

.cart-qty{
  display: flex;
  align-items: center;
  gap: 8px;
  background: white;
  border-radius: var(--radius-sm);
  padding: 4px;
  border: 1px solid var(--border);
}

.cart-qty button{
  background: var(--primary);
  border: none;
  color: white;
  width: 28px;
  height: 28px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 700;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  justify-content: center;
}

.cart-qty button:hover{
  background: var(--primary-light);
  transform: scale(1.1);
}

.cart-qty span{
  min-width: 24px;
  text-align: center;
  font-weight: 600;
  color: var(--primary);
}

.cart-total{
  font-weight: 700;
  color: var(--primary);
  font-size: 1rem;
}

#cart > p{
  padding: 16px 24px;
  background: #f8fafc;
  border-top: 2px solid var(--border);
  border-bottom: 2px solid var(--border);
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--primary);
  margin: 0;
}

#studentName, #studentSection{
  width: 100%;
  padding: 14px 16px;
  border-radius: var(--radius-sm);
  border: 2px solid var(--border);
  font-size: 15px;
  font-family: inherit;
  transition: all 0.3s ease;
  background: white;
  margin-bottom: 12px;
}

#studentName:focus, #studentSection:focus{
  outline: none;
  border-color: var(--primary-light);
  box-shadow: 0 0 0 4px rgba(59,130,246,0.1);
}

#cart .checkout-btn, #cart button[onclick="placeOrder()"] {
  background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
  color: white;
  border: none;
  padding: 16px;
  border-radius: var(--radius-sm);
  width: 100%;
  font-weight: 700;
  font-size: 16px;
  cursor: pointer;
  font-family: inherit;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(16,185,129,0.3);
}

#cart button[onclick="placeOrder()"]:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(16,185,129,0.4);
}

/* Floating elements */
#floatingAdd{
  position: fixed;
  pointer-events: none;
  z-index: 10000;
  font-weight: 700;
  color: var(--accent);
  font-size: 24px;
  display: none;
  text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

@keyframes floatUp {
  0% { transform: translateY(0) scale(1); opacity: 1; }
  100% { transform: translateY(-60px) scale(1.3); opacity: 0; }
}

/* Rules Popup */
#rulesPopup{
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.7);
  backdrop-filter: blur(4px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 10003;
  padding: 20px;
}

#rulesPopup .popup-box{
  background: white;
  padding: 40px 30px;
  border-radius: var(--radius);
  max-width: 420px;
  width: 100%;
  text-align: center;
  box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
  animation: popupSlide 0.3s ease;
}

@keyframes popupSlide {
  from { transform: translateY(-20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

#rulesPopup h2{
  color: var(--primary);
  margin-bottom: 20px;
  font-size: 1.8rem;
}

#rulesPopup p{
  color: var(--muted);
  margin: 12px 0;
  font-size: 1rem;
  line-height: 1.6;
}

#rulesPopup button{
  background: var(--primary);
  color: white;
  padding: 14px 32px;
  border-radius: var(--radius-sm);
  border: 0;
  margin-top: 20px;
  cursor: pointer;
  font-weight: 600;
  font-size: 16px;
  font-family: inherit;
  transition: all 0.3s ease;
  box-shadow: var(--shadow);
}

#rulesPopup button:hover{
  background: var(--primary-light);
  transform: translateY(-2px);
  box-shadow: var(--shadow-lg);
}

/* Footer Marquee */
.footer-marquee{
  position: fixed;
  bottom: 60px;
  width: 100%;
  background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
  color: #92400e;
  font-weight: 600;
  white-space: nowrap;
  overflow: hidden;
  border-top: 2px solid #fbbf24;
  border-bottom: 2px solid #fbbf24;
  padding: 8px 0;
  font-size: 15px;
  z-index: 999;
}

.footer-marquee span{
  display: inline-block;
  padding-left: 100%;
  animation: scrollText 20s linear infinite;
}

@keyframes scrollText {
  0% { transform: translateX(0); }
  100% { transform: translateX(-100%); }
}

/* Footer Buttons */
#footerButtons{
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  display: flex;
  justify-content: center;
  gap: 16px;
  padding: 12px 20px;
  background: white;
  box-shadow: 0 -4px 6px -1px rgba(0,0,0,0.1);
  z-index: 1000;
  border-top: 2px solid var(--border);
}

#footerButtons button{
  flex: 1;
  max-width: 200px;
  padding: 14px 20px;
  border: none;
  border-radius: var(--radius-sm);
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  font-family: inherit;
  transition: all 0.3s ease;
  box-shadow: var(--shadow);
}

#menuBtn{
  background: var(--primary);
  color: white;
}

#menuBtn:hover{
  background: var(--primary-light);
  transform: translateY(-2px);
}

#viewOrderBtn{
  background: var(--success);
  color: white;
}

#viewOrderBtn:hover{
  background: #059669;
  transform: translateY(-2px);
}

@media (min-width: 960px) {
  #footerButtons { display: none !important; }
  .footer-marquee { bottom: 0; }
}

/* Mobile Responsive */
@media (max-width: 960px) {
  #cart { display: none; }
  .container{
    margin-top: 20px;
    padding: 16px;
    padding-bottom: 180px; /* footerButtons + marquee */
  }
}
  
  .header-section {
    padding: 40px 25px;
    border-radius: 20px;
  }
  
  .header-logo {
    width: 90px;
    height: 90px;
  }
  
  .header-section h1{
    font-size: 2rem;
  }
  
  .header-section .subtitle{
    font-size: 1.2rem;
  }
  
  .menu-grid{
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 16px;
  }
  
  .item img{
    height: 160px;
  }
  
  .navdiv{
    height: 60px;
  }
  
  .logo a{
    font-size: 22px;
  }
  
  .navbar button{
    padding: 8px 18px;
  }
  
  .navbar button a{
    font-size: 14px;
  }
}

@media (max-width: 480px) {
  .header-section {
    padding: 30px 20px;
  }
  
  .header-logo {
    width: 70px;
    height: 70px;
  }
  
  .header-section h1{
    font-size: 1.6rem;
  }
  
  .header-section .subtitle{
    font-size: 1rem;
  }
  
  .menu-grid{
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 12px;
  }
  
  .item img{
    height: 160px;
  }
  
  .filter-scroll button{
    padding: 8px 18px;
    font-size: 14px;
  }
  
  #footerButtons button{
    font-size: 14px;
    padding: 12px 16px;
  }
}

/* QR Code styling */
#qrCode{
  text-align: center;
  margin-top: 30px;
  padding: 20px;
  background: white;
  border-radius: var(--radius);
  box-shadow: var(--shadow);
}


/* Order Limit Popup */
#orderLimitPopup {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.7);
  backdrop-filter: blur(4px);
  display: none;
  align-items: center;
  justify-content: center;
  z-index: 10010;
  padding: 20px;
}
#orderLimitPopup .popup-box {
  background: white;
  padding: 40px 30px;
  border-radius: var(--radius);
  max-width: 420px;
  width: 100%;
  text-align: center;
  box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
  animation: popupSlide 0.3s ease;
}
#orderLimitPopup h2 {
  color: var(--danger);
  margin-bottom: 20px;
  font-size: 1.5rem;
}
#orderLimitPopup p {
  color: var(--muted);
  margin: 12px 0;
  font-size: 1rem;
  line-height: 1.6;
}
#orderLimitPopup button {
  background: var(--primary);
  color: white;
  padding: 12px 32px;
  border-radius: var(--radius-sm);
  border: 0;
  margin-top: 20px;
  cursor: pointer;
  font-weight: 600;
  font-size: 16px;
  font-family: inherit;
  transition: all 0.3s ease;
  box-shadow: var(--shadow);
}
#orderLimitPopup button:hover {
  background: var(--primary-light);
  transform: translateY(-2px);
  box-shadow: var(--shadow-lg);
}

  /* Phones */
  @media (max-width: 600px) {
    .container {
      padding: 8px;
      margin-top: 8px;
      padding-bottom: 120px;
    }
    .header-section {
      padding: 18px 8px;
      border-radius: 12px;
    }
    .header-logo {
      width: 48px;
      height: 48px;
    }
    .header-section h1 {
      font-size: 1.1rem;
    }
    .header-section .subtitle {
      font-size: 0.85rem;
    }
    .menu-grid {
      grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
      gap: 8px;
    }
    .item img {
      height: 90px;
      padding: 4px;
    }
    .cart-thumb img {
      width: 40px;
      height: 40px;
    }
    #footerButtons button {
      font-size: 12px;
      padding: 8px 8px;
      max-width: 120px;
    }
    .filter-scroll button {
      padding: 6px 10px;
      font-size: 12px;
    }
    .navbar button {
      padding: 6px 10px;
      font-size: 12px;
    }
    .logo a {
      font-size: 16px;
    }
    .navdiv {
      height: 40px;
    }
    #cartContent {
      padding: 10px;
      gap: 8px;
    }
    #cart .checkout-btn, #cart button[onclick="placeOrder()"] {
      padding: 10px;
      font-size: 13px;
    }
    #studentName, #studentSection {
      padding: 8px 8px;
      font-size: 13px;
      margin-bottom: 10px;
    }
    .search-bar {
      flex-direction: row;
      gap: 0;
      align-items: stretch;
    }
    .search-bar input {
      width: 100%;
      min-width: 0;
      box-sizing: border-box;
    }
    .search-bar button {
      width: auto;
      min-width: 44px;
      box-sizing: border-box;
      margin: 0;
      display: inline-block;
    }
  }

  /* Tablets & big phones */
  @media (max-width: 768px) {
    .container {
      padding: 12px;
      margin-top: 12px;
      padding-bottom: 140px;
    }
    .header-section {
      padding: 28px 12px;
      border-radius: 16px;
    }
    .header-logo {
      width: 70px;
      height: 70px;
    }
    .header-section h1 {
      font-size: 1.4rem;
    }
    .header-section .subtitle {
      font-size: 1.1rem;
    }
    .menu-grid {
      grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
      gap: 12px;
    }
    .item img {
      height: 120px;
      padding: 6px;
    }
    .cart-thumb img {
      width: 55px;
      height: 55px;
    }
    #footerButtons button {
      font-size: 13px;
      padding: 10px 12px;
      max-width: 150px;
    }
    .filter-scroll button {
      padding: 8px 14px;
      font-size: 13px;
    }
    .navbar button {
      padding: 8px 14px;
      font-size: 13px;
    }
    .logo a {
      font-size: 18px;
    }
    .navdiv {
      height: 50px;
    }
    #cartContent {
      padding: 16px;
      gap: 12px;
    }
    #cart .checkout-btn, #cart button[onclick="placeOrder()"] {
      padding: 12px;
      font-size: 14px;
    }
    #studentName, #studentSection {
      padding: 10px 10px;
      font-size: 14px;
    }
  }
</style>
<!-- Order Limit Popup -->
<div id="orderLimitPopup">
  <div class="popup-box">
    <h2>Order Limit Exceeded</h2>
    <p>You can only order up to 10 items per transaction.</p>
    <button onclick="closeOrderLimitPopup()">OK</button>
  </div>
</div>

</head>

<!-- HTML -->
<body>

<!-- Splash/Home Screen Overlay -->
<div id="splashScreen" style="position:fixed;inset:0;z-index:99999;background:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center;transition:opacity 0.5s;">
  <img id="splashLogo" src="images/smhs.png" alt="SMHS Logo" style="width:120px;height:120px;margin-bottom:32px;opacity:0;transition:opacity 1s;">
  <h1 id="splashTitle" style="color:#912b19;font-size:2.2rem;font-weight:800;letter-spacing:1px;text-shadow:0 2px 8px rgba(0,0,0,0.08);margin-bottom:12px;opacity:0;transition:opacity 1s;">SMHS Canteen</h1>
  <p id="splashSubtitle" style="color:#912b19;font-size:1.1rem;opacity:0.7;margin-bottom:40px;opacity:0;transition:opacity 1s;">Web-based QR Code Food Ordering</p>
  <button id="getStartedBtn" style="padding:16px 44px;font-size:1.1rem;font-weight:700;background:#912b19;color:#fff;border:none;border-radius:32px;box-shadow:0 2px 12px rgba(0,0,0,0.10);cursor:pointer;transition:background 0.2s;">Get Started</button>
</div>

<nav class="navbar">
  <div class="navdiv">
    <div class="logo"><a href="#">SMHS Canteen</a></div>
    <ul>
      <button><a href="#">Order Now</a></button>
    </ul>
  </div>
</nav>

<div id="bg"></div>
<div id="floatingAdd">+1</div>

<!-- Rules Popup -->
<div id="rulesPopup">
  <div class="popup-box" style="padding:18px 10px;max-width:320px;">
    <h2 style="font-size:0.98rem;margin-bottom:8px;">🧾 Ordering Rules</h2>
    <p style="margin-bottom:5px;font-size:0.82rem;"><b style="font-size:0.85rem;">1️⃣ One active order at a time per student</b><br>
    <span style="font-size:0.8rem;">Please wait until your current order is completed before placing another.</span></p>
    <p style="margin-bottom:5px;font-size:0.82rem;"><b style="font-size:0.85rem;">2️⃣ Review your order before submitting</b><br>
    <span style="font-size:0.8rem;">Orders cannot be edited after confirmation.</span></p>
    <p style="margin-bottom:5px;font-size:0.82rem;"><b style="font-size:0.85rem;">3️⃣ Use your real name and correct section</b><br>
    <span style="font-size:0.8rem;">Incorrect details may cause delays during pickup.</span></p>
    <h2 style="font-size:0.88rem;margin:10px 0 5px;">⏱️ Pickup & QR Code Rules</h2>
    <p style="margin-bottom:5px;font-size:0.82rem;"><b style="font-size:0.85rem;">5️⃣ Show your QR code at the canteen counter</b><br>
    <span style="font-size:0.8rem;">Screenshots are allowed, but the QR must be clear.</span></p>
    <p style="margin-bottom:5px;font-size:0.82rem;"><b style="font-size:0.85rem;">6️⃣ Pick up your order within the estimated time</b><br>
    <span style="font-size:0.8rem;">Unclaimed orders may be canceled.</span></p>
    <p style="margin-bottom:5px;font-size:0.82rem;"><b style="font-size:0.85rem;">7️⃣ Each QR code can be used only once</b><br>
    <span style="font-size:0.8rem;">Reusing a QR code is not allowed.</span></p>
    <button onclick="agreeRules()" style="font-size:0.88rem;padding:7px 16px;">I Agree & Continue</button>
  </div>
</div>

<div class="container">

<!-- Cooldown Popup -->
<div id="cooldownPopup" style="position:fixed;inset:0;background:rgba(0,0,0,0.7);backdrop-filter:blur(4px);display:none;align-items:center;justify-content:center;z-index:10011;padding:20px;">
  <div class="popup-box">
    <h2 style="color:var(--primary);margin-bottom:18px;font-size:1.3rem;">⏳ Cooldown Active</h2>
    <p id="cooldownPopupMsg" style="margin-bottom:10px;font-size:1rem;color:var(--muted);"></p>
    <p style="margin-bottom:18px;font-size:1.1rem;color:var(--danger);font-weight:600;">Wait <span id="cooldownPopupTimer">30 seconds</span></p>
    <button id="cooldownPopupBtn" style="background:var(--primary);color:white;padding:12px 32px;border-radius:var(--radius-sm);border:0;margin-top:10px;cursor:pointer;font-weight:600;font-size:16px;box-shadow:var(--shadow);">OK</button>
  </div>
</div>

  <!-- Stylish Header Section -->
  <div class="header-section">
    <div class="header-content">
      <div class="header-logo"></div>
      <h1>Sumulong Memorial High School</h1>
      <div class="header-divider"></div>
      <p class="subtitle">Web-based QR Code Food Ordering System</p>
    </div>
  </div>

  <div id="menuSection">
    <!-- Search Bar -->
    <div class="search-bar">
      <input type="text" class="search-input" placeholder="Search for food & drinks...">
      <button onclick="searchMenu()">🔍</button>
    </div>

    <!-- Filter Buttons -->
    <div class="filter-scroll">
      <button onclick="filterMenu('All')">All Items</button>
      <button onclick="filterMenu('Snacks')">Snacks</button>
      <button onclick="filterMenu('Drinks')">Drinks</button>
      <button onclick="filterMenu('Meals')">Meals</button>
      <button onclick="filterMenu('Biscuit')">Biscuit</button>
    </div>

    <!-- Menu Grid -->
    <div id="menu" class="menu-grid">Loading menu...</div>


  </div>

  <!-- Cart -->
  <div id="cart">
    <div id="cartContent">
      <ul id="cartItems"></ul>
      <p><b>Total:</b> ₱<span id="total">0</span></p>
      <input type="text" id="studentName" placeholder="Enter your name">
      <?php
        $sections_html = '';
        $have_sections = false;
        if (isset($conn)) {
          $res = @$conn->query("SELECT name FROM sections WHERE active=1 ORDER BY sort_order ASC, name ASC");
          if ($res && $res->num_rows>0) {
            $have_sections = true;
            $sections_html .= '<option value="" disabled selected>Choose your section</option>';
            while($r = $res->fetch_assoc()){
              $nm = htmlspecialchars($r['name'], ENT_QUOTES);
              $sections_html .= "<option>$nm</option>";
            }
          }
        }
        if (!$have_sections) {
          $sections_html = '<option value="" disabled selected>Choose your section</option>'
            . '<option>ICT</option><option>ABM</option><option>HUMSS</option><option>STEM</option><option>GAS</option><option>TVL</option><option>Other</option>';
        }
        echo '<select id="studentSection" aria-label="Choose your section">'.$sections_html.'</select>';
      ?>
      <button onclick="placeOrder()">Place Order</button>
    </div>
  </div>

  <!-- QR Code -->
  <div id="qrCode" style="display:none"></div>
</div>

<!-- Footer Moving Text -->
<div class="footer-marquee">
  <span>🍔 Welcome to Sumulong Canteen! Enjoy our fresh Snacks, Drinks, Meals & Desserts! 🥤</span>
</div>

<!-- Footer Buttons -->
<div id="footerButtons">
  <button id="menuBtn">☰ Menu</button>
  <button id="viewOrderBtn">🛒 View Order (<span id="footerCartCount">0</span>)</button>
</div>

<!-- Scripts -->
<script>

// Cooldown Popup logic
function showCooldownPopup(seconds) {
  let popup = document.getElementById('cooldownPopup');
  let msg = document.getElementById('cooldownPopupMsg');
  let timer = document.getElementById('cooldownPopupTimer');
  if (!popup) return;
  popup.style.display = 'flex';
  msg.textContent = 'You must wait before placing another order.';
  timer.textContent = seconds + ' seconds';
  let remaining = seconds;
  let interval = setInterval(function() {
    remaining--;
    timer.textContent = remaining + ' seconds';
    if (remaining <= 0) {
      clearInterval(interval);
      popup.style.display = 'none';
    }
  }, 1000);
  document.getElementById('cooldownPopupBtn').onclick = function() {
    popup.style.display = 'none';
    clearInterval(interval);
  };
}


// Splash screen logic
window.addEventListener('DOMContentLoaded', function() {
  var splash = document.getElementById('splashScreen');
  var btn = document.getElementById('getStartedBtn');
  var logo = document.getElementById('splashLogo');
  var title = document.getElementById('splashTitle');
  var subtitle = document.getElementById('splashSubtitle');
  setTimeout(function() {
    if (logo) logo.style.opacity = '1';
    if (title) title.style.opacity = '1';
    if (subtitle) subtitle.style.opacity = '1';
  }, 100);
  if (splash && btn) {
    btn.addEventListener('click', function() {
      splash.style.opacity = '0';
      setTimeout(function(){ splash.style.display = 'none'; }, 500);
    });
  }
});
</script>
<script>
// Rules
function agreeRules(){ document.getElementById("rulesPopup").style.display="none"; }

// Search
function searchMenu() {
  let query = document.querySelector(".search-input").value.toLowerCase();
  document.querySelectorAll(".item").forEach(card=>{
    let name = card.querySelector("h4").textContent.toLowerCase();
    card.style.display = name.includes(query) ? "block" : "none";
  });
}
document.querySelector(".search-input").addEventListener("keypress", e=>{ if(e.key==="Enter") searchMenu(); });

// Cart Logic
let cart=[], total=0, currentCategory="All";
document.getElementById("menuSection").style.display="block";
document.getElementById("cart").style.display="block";


function addToCart(id,name,price,image,event){
  const card = document.querySelector(`#menu .item[data-id='${id}']`);
  const availableStock = card ? Number(card.dataset.stock||0) : Infinity;

  // Limit: max 10 items in cart (sum of all quantities)
  const cartTotalQty = cart.reduce((sum, i) => sum + i.quantity, 0);
  if (cartTotalQty >= 10) {
    showOrderLimitPopup();
    return;
  }

  let existing = cart.find(i=>i.id===id);
  const currentQty = existing ? existing.quantity : 0;
  if (currentQty + 1 > availableStock) {
    alert('Cannot add more — only ' + availableStock + ' left in stock.');
    return;
  }

  if(existing){ existing.quantity++; existing.total = existing.price*existing.quantity; }
  else{ cart.push({id,name,price,image,quantity:1,total:price}); }
  total = cart.reduce((sum,i)=>sum+i.total,0);
  renderCart();

  // +1 animation
  let floatElem = document.getElementById("floatingAdd");
  floatElem.style.left = event.clientX+"px";
  floatElem.style.top = event.clientY+"px";
  floatElem.style.display="block";
  floatElem.style.animation="floatUp 0.8s forwards";
  setTimeout(()=>{ floatElem.style.display="none"; floatElem.style.animation=""; },800);
}

function renderCart(){
  let list = document.getElementById("cartItems");
  list.innerHTML = "";
  cart.forEach((item,index)=>{
    let li = document.createElement("li");
    li.className = 'cart-card';
    li.innerHTML = `
      <div class="cart-thumb"><img src="uploads/${item.image}" alt="${item.name}"></div>
      <div class="cart-body">
        <div class="cart-title">${item.name}</div>
        <div class="cart-meta">₱${item.price} × ${item.quantity}</div>
      </div>
      <div class="cart-actions">
        <div class="cart-qty">
          <button onclick="changeQuantity(${index},-1)">−</button>
          <span>${item.quantity}</span>
          <button onclick="changeQuantity(${index},1)">+</button>
        </div>
        <div class="cart-total">₱${item.total}</div>
      </div>
    `;
    list.appendChild(li);
  });
  document.getElementById("total").textContent = total;
  updateFooterCartCount();
}

function changeQuantity(index,delta){
  const item = cart[index];
  if (!item) return;
  const card = document.querySelector(`#menu .item[data-id='${item.id}']`);
  const availableStock = card ? Number(card.dataset.stock||0) : Infinity;

  // Limit: max 10 items in cart (sum of all quantities)
  if (delta > 0) {
    const cartTotalQty = cart.reduce((sum, i) => sum + i.quantity, 0);
    if (cartTotalQty >= 10) {
      showOrderLimitPopup();
      return;
    }
    if (item.quantity + delta > availableStock) {
      alert('Cannot increase quantity — only ' + availableStock + ' left in stock.');
      return;
    }
  }

  item.quantity += delta;
  if(item.quantity<=0) cart.splice(index,1);
  else item.total = item.price*item.quantity;
  total = cart.reduce((sum,i)=>sum+i.total,0);
  renderCart();
}

function placeOrder(){
  // 30-second cooldown using sessionStorage
  const now = Date.now();
  const lastOrder = sessionStorage.getItem('lastOrderTime');
  if (lastOrder && now - parseInt(lastOrder, 10) < 30000) {
  const wait = Math.ceil((30000 - (now - parseInt(lastOrder, 10))) / 1000);
  showCooldownPopup(wait);
  return;
}

  let name=document.getElementById("studentName").value.trim();
  let section=document.getElementById("studentSection").value.trim();
  if(cart.length==0){ alert("Cart is empty!"); return; }
  if(!name){ alert("Enter your name!"); return; }
  if(!section){ alert("Enter your section!"); return; }

  let items = cart.map(i=>`${i.name} x${i.quantity}`).join(", ");
  let itemsJson = JSON.stringify(cart.map(i=>({id:i.id, quantity:i.quantity})));

  let xhr = new XMLHttpRequest();
  xhr.open("POST","student_order.php",true);
  xhr.setRequestHeader("Content-type","application/x-www-form-urlencoded");
  xhr.onload = function () {
    if (xhr.status !== 200) {
      alert("Server error. Please try again.");
      return;
    }

    if (!this.responseText || this.responseText.trim() === "") {
      alert("Order failed. Please refresh and try again.");
      return;
    }

    document.getElementById("qrCode").innerHTML = this.responseText;
    document.getElementById("qrCode").style.display = "block";

    cart = [];
    total = 0;
    renderCart();
    // Set cooldown after successful order
    sessionStorage.setItem('lastOrderTime', Date.now().toString());
  };

  xhr.send("name="+encodeURIComponent(name)+"&section="+encodeURIComponent(section)+"&items="+encodeURIComponent(items)+"&total="+total+"&items_json="+encodeURIComponent(itemsJson));
}

// Load Menu
function loadMenu(){
  fetch("menu_api.php").then(res=>res.json()).then(data=>{
    let html="";
    data.forEach(item=>{
      const stock = Number(item.stock || 0);
      let category = item.category === 'Desserts' ? 'Biscuit' : item.category;
      const available = (item.status==="available" && stock>0);
      if(available){
        html+=`<div class="item" data-id="${item.id}" data-stock="${stock}" data-category="${category}">
          <img src="uploads/${item.image}" alt="${item.name}">
          <div class="body">
            <h4>${item.name}</h4>
            <p><b>₱${item.price}</b></p>
            <p style="color:var(--muted);font-size:0.85rem">${category}</p>
            ${stock > 0 ? (stock <= 5 ? `<p style=\"color:#d97706;font-weight:600;font-size:0.85rem\">⚠ Only ${stock} left</p>` : `<p style=\"color:var(--success);font-weight:500;font-size:0.85rem\">✓ ${stock} available</p>`) : ''}
            <div class="meta">
              <button onclick="addToCart(${item.id},'${item.name}',${item.price},'${item.image}',event)">Add to Cart</button>
            </div>
          </div>
        </div>`;
      } else {
        html+=`<div class="item soldout" data-id="${item.id}" data-stock="${stock}" data-category="${category}">
          <img src="uploads/${item.image}" alt="${item.name}">
          <div class="body">
            <h4>${item.name}</h4>
            <p><b>₱${item.price}</b></p>
            <p style="color:var(--danger);font-weight:600">Sold Out</p>
            <p style="color:var(--muted);font-size:0.85rem">Stock: ${stock}</p>
          </div>
        </div>`;
      }
    });
    document.getElementById("menu").innerHTML=html;
    filterMenu(currentCategory);
  }).catch(err=>console.error(err));
}

// Filter Grid Menu
function filterMenu(category){
  currentCategory=category;
  document.querySelectorAll("#menu .item").forEach(card=>{
    card.style.display=(category==="All"||card.dataset.category===category)?"block":"none";
  });
}



function updateFooterCartCount(){ 
  document.getElementById("footerCartCount").textContent=cart.reduce((sum,i)=>sum+i.quantity,0); 
}

// Footer Buttons
document.getElementById("menuBtn").addEventListener("click",()=>{ 
  document.getElementById("menuSection").style.display="block"; 
  document.getElementById("cart").style.display="none"; 
  document.getElementById("qrCode").style.display = "none";
});

document.getElementById("viewOrderBtn").addEventListener("click", ()=>{
  document.getElementById("menuSection").style.display="none";
  document.getElementById("cart").style.display="block";
  document.getElementById("cartContent").style.display="block";
  document.getElementById("qrCode").style.display = "block";
});

// Initial Load
loadMenu();
</script>
<script>
// Order Limit Popup logic
function showOrderLimitPopup() {
  document.getElementById('orderLimitPopup').style.display = 'flex';
}
function closeOrderLimitPopup() {
  document.getElementById('orderLimitPopup').style.display = 'none';
}
</script>
</body>
</html>