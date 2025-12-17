import './bootstrap';
(function makeClouds(){
  const layer = document.getElementById('cloudLayer');
  const count = Math.floor(window.innerWidth < 640 ? 10 : 18);

  for(let i=0;i<count;i++){
    const c = document.createElement('div');
    c.className = 'cloud';
    const w = 80 + Math.random()*220;
    const h = Math.round(w * (0.28 + Math.random()*0.22));

    c.style.width = w + 'px';
    c.style.height = h + 'px';
    c.style.top = (Math.random()*75) + 'vh';
    c.style.left = (-Math.random()*40 - 10) + 'vw';
    c.style.opacity = (0.15 + Math.random()*0.35).toFixed(2);

    c.animate(
      [{ transform: 'translateX(0)' },
       { transform: `translateX(${150 + Math.random()*150}vw)` }],
      { duration: 25000 + Math.random()*45000, iterations: Infinity }
    );
    layer.appendChild(c);
  }
})();

function registerUser() {
  let name = document.getElementById("name").value.trim();
  let username = document.getElementById("username").value.trim();
  let password = document.getElementById("password").value.trim();
  let avatarFile = document.getElementById("avatar").files[0];

  let users = JSON.parse(localStorage.getItem("watchit_users")) || [];

  // Cek username dipakai
  if (users.some(u => u.username === username)) {
    alert("Username sudah digunakan!");
    return;
  }

  // Convert avatar → base64
  let reader = new FileReader();
  reader.onload = function(e) {
    let newUser = {
      name,
      username,
      password,
      avatar: avatarFile ? e.target.result : "img/default-avatar.png",
      favorites: [],
      highscore: 0
    };

    users.push(newUser);
    localStorage.setItem("watchit_users", JSON.stringify(users));

    // Set user yg sedang login
    localStorage.setItem("watchit_current", JSON.stringify(newUser));

    window.location.href = "profile.html";
  };

  if (avatarFile) reader.readAsDataURL(avatarFile);
  else reader.onload();
}
function register() {
  const username = document.getElementById("reg_username").value.trim();
  const password = document.getElementById("reg_password").value.trim();
  const name = document.getElementById("reg_name").value.trim();
  const avatar = "img/avatar-default.png"; // atau pilih avatar yang ada

  const newUser = {
    username: username,
    password: password,
    name: name,
    avatar: avatar,
    favorites: [],
    highscore: 0
  };

  // simpan user baru
  localStorage.setItem("watchit_current", JSON.stringify(newUser));

  // pindah ke dashboard
  window.location.href = "dashboard.html";

  // // Buat chart nya jgn di apus atau di pindah plis :(
  // document.addEventListener('refreshGenreChart', () => location.reload());
}