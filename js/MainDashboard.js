
document.addEventListener("DOMContentLoaded", () => {

  
    //  1. PROGRESS BAR — animasi dari 0 ke nilai target
    //  (nilai sudah ada di inline style="width: X%" dari HTML)
     
  const fills = document.querySelectorAll(".progress-fill");

  fills.forEach(fill => {
    const target = fill.style.width; 
    fill.style.width = "0%";        

    requestAnimationFrame(() => {
      setTimeout(() => {
        fill.style.width = target;   
      }, 200);
    });
  });


    //  2. QUICK ACTION BUTTONS — feedback klik
  document.querySelectorAll(".action-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      btn.style.transform = "scale(0.96)";
      setTimeout(() => { btn.style.transform = ""; }, 150);
    });
  });


    //  3. NOTIF ITEMS — klik untuk dismiss
  document.querySelectorAll(".notif-item").forEach(item => {
    item.style.cursor = "pointer";
    item.addEventListener("click", () => {
      item.style.transition = "opacity 0.3s, transform 0.3s";
      item.style.opacity = "0";
      item.style.transform = "translateX(10px)";
      setTimeout(() => { item.remove(); }, 300);
    });
  });

});