
<!-- Transparent Footer -->
<footer style="background-color:rgba(0,0,0,0.2); color:white; padding:60px 20px; font-family:Arial, sans-serif; backdrop-filter: blur(10px);">
  <div style="max-width:1200px; margin:0 auto; display:flex; flex-wrap:wrap; gap:40px; justify-content:space-between;">

    <!-- Contact Info -->
    <div style="flex:1; min-width:250px;">
      <h3 style="color:#FFD700; margin-bottom:20px;">TINASCO</h3>
      <p>Republic of Türkiye Street, Ghana National Mosque Complex</p>
      <p>P.O.BOX LG 1077 Accra, GHANA</p>
    </div>

    <!-- Quick Links -->
    <div style="flex:1; min-width:250px;">
      <h3 style="color:#FFD700; margin-bottom:20px;">Quick Links</h3>
      <ul style="list-style:none; padding:0; line-height:2;">
        <li><a href="#" style="color:white; text-decoration:none; transition: color 0.3s;">Academic Calendar</a></li>
        <!--
        <li><a href="#" style="color:white; text-decoration:none; transition: color 0.3s;">Student Portal</a></li>
        <li><a href="#" style="color:white; text-decoration:none; transition: color 0.3s;">Parent Portal</a></li>
        -->
        <li><a href="#" style="color:white; text-decoration:none; transition: color 0.3s;">News & Events</a></li>
        <!--
        <li><a href="#" style="color:white; text-decoration:none; transition: color 0.3s;">Careers</a></li>
        <li><a href="#" style="color:white; text-decoration:none; transition: color 0.3s;">Privacy Policy</a></li>
        -->
      </ul>
    </div>

    <!-- Newsletter -->
     <!--
    <div style="flex:1; min-width:250px;">
      <h3 style="color:#FFD700; margin-bottom:20px;">Stay Connected</h3>
      <p>Subscribe to our newsletter for updates</p>
      <form style="display:flex; gap:10px; margin-top:10px;">
        <input type="email" placeholder="Your email" style="flex:1; padding:10px; border-radius:5px; border:none; outline:none;">
        <button type="submit" style="padding:10px 20px; border:none; background-color:#FFD700; color:#063d76; font-weight:bold; border-radius:5px; cursor:pointer;">Subscribe</button>
      </form>
-->
    
    </div>
  </div>

  <!-- Footer Bottom -->
  <div style="text-align:center; margin-top:50px; font-size:14px; color:#ccc;">
    &copy; 2025 TINASCO. All Rights Reserved.
  </div>
</footer>

<!-- Include Font Awesome for social icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<!-- Optional Hover Effects -->
<style>

</style>


  <script>
    // Navigation toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const navUl = document.querySelector('nav ul');
    const dropdownParents = document.querySelectorAll('nav ul li > a');

    menuToggle.addEventListener('click', () => { navUl.classList.toggle('showing'); });
    dropdownParents.forEach(link => {
      link.addEventListener('click', (e) => {
        const parentLi = link.parentElement;
        if(parentLi.querySelector('ul') && window.innerWidth<=768){
          e.preventDefault(); parentLi.classList.toggle('show');
        }
      });
    });

    // Trustees toggle
    const trustees = document.querySelectorAll('.trustee');
    const prevBtn = document.querySelector('.prev');
    const nextBtn = document.querySelector('.next');
    let current = 0;

    function showTrustee(index){
      trustees.forEach((t,i)=>t.classList.toggle('active', i===index));
    }

    prevBtn.addEventListener('click', ()=>{
      current=(current-1+trustees.length)%trustees.length;
      showTrustee(current);
    });

    nextBtn.addEventListener('click', ()=>{
      current=(current+1)%trustees.length;
      showTrustee(current);
    });
  </script>
