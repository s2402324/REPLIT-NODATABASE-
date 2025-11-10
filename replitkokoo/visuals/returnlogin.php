<header class="login-header">
  <div class="return-button">
    <a class="home-btn" href="javascript:history.back()">
      <img src="WEB_KOKOBAP/pics/LOGO.png" alt="Back Logo">
      <span>Return</span>
    </a>
  </div>
</header>

<style>
.login-header {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  width: 100%;
  padding: 15px;
  background: #f1e6da;
  z-index: 1000;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.return-button {
  display: flex;
  justify-content: center;
  align-items: center;
}

.home-btn {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 10px 16px;
  background: #d44521;  
  color: #fff;
  font-weight: bold;
  text-decoration: none;
  border-radius: 8px;
  transition: background 0.3s, transform 0.2s;
}

.home-btn img {
  width: 24px;
  height: 24px;
}

.home-btn:hover {
  background: #a83218;
  transform: translateY(-2px);
}

@media (max-width: 480px) {
  .login-header {
    padding: 10px;
  }
  
  .home-btn {
    padding: 8px 14px;
    font-size: 14px;
  }
  
  .home-btn img {
    width: 20px;
    height: 20px;
  }
}
</style>
