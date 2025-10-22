document.addEventListener("DOMContentLoaded", () => {
  const toOtp = document.getElementById("to-otp");
  const backLogin = document.getElementById("back-login");
  const loginCard = document.querySelector(".login-card");
  const otpCard = document.querySelector(".otp-card");

  if (toOtp) {
    toOtp.addEventListener("click", (e) => {
      e.preventDefault();
      loginCard.style.display = "none";
      otpCard.style.display = "block";
    });
  }

  if (backLogin) {
    backLogin.addEventListener("click", (e) => {
      e.preventDefault();
      otpCard.style.display = "none";
      loginCard.style.display = "block";
    });
  }
});
