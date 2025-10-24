<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard | Chat App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-color: #2e3b4e; /* Darker primary color */
      --secondary-color: #4c5a73; /* More neutral color */
      --accent-color: #00b894; /* A calmer accent color */
      --dark-color: #2d3436; /* Dark background */
      --light-color: #f5f6fa; /* Lighter text */
      --success-color: #00b894;
      --warning-color: #fdcb6e;
      --info-color: #0984e3;
    }
    
    body {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); /* More neutral gradient */
      font-family: 'Segoe UI', 'Roboto', sans-serif;
      color: var(--light-color);
      margin: 0;
      min-height: 100vh;
      overflow-x: hidden;
    }

    .dashboard-container {
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
      align-items: center;
      height: 100%;
      padding: 30px 20px;
      position: relative;
    }

    /* Floating glassmorphism header */
    .header {
      text-align: center;
      margin-bottom: 40px;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 25px 40px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.18);
      width: 90%;
      max-width: 800px;
      position: relative;
      z-index: 2;
      animation: fadeInDown 0.8s ease-out;
    }

    .header h2 {
      font-weight: 700;
      margin-bottom: 8px;
      font-size: 2.2rem;
      background: linear-gradient(to right, #fff, #e0e0e0);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .header p {
      font-size: 1.1rem;
      opacity: 0.9;
      margin-bottom: 0;
    }

    /* User list container with glassmorphism effect */
    .user-list {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      width: 90%;
      max-width: 800px;
      padding: 25px;
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.18);
      overflow-y: auto;
      max-height: 65vh;
      margin-bottom: 30px;
      animation: fadeInUp 0.8s ease-out;
    }

    /* Custom scrollbar */
    .user-list::-webkit-scrollbar {
      width: 8px;
    }

    .user-list::-webkit-scrollbar-track {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 10px;
    }

    .user-list::-webkit-scrollbar-thumb {
      background: rgba(255, 255, 255, 0.3);
      border-radius: 10px;
    }

    .user-list::-webkit-scrollbar-thumb:hover {
      background: rgba(255, 255, 255, 0.5);
    }

    /* User item with hover animation */
    .user-item {
      display: flex;
      align-items: center;
      padding: 15px 20px;
      margin-bottom: 15px;
      border-radius: 15px;
      background: rgba(255, 255, 255, 0.15);
      cursor: pointer;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .user-item:last-child {
      margin-bottom: 0;
    }

    .user-item:hover {
      background: rgba(255, 255, 255, 0.25);
      transform: translateY(-3px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .user-item::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: 0.5s;
    }

    .user-item:hover::before {
      left: 100%;
    }

    /* User image with status indicator */
    .user-img-container {
      position: relative;
      margin-right: 20px;
    }

    .user-img {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid rgba(255, 255, 255, 0.3);
      transition: all 0.3s ease;
    }

    .user-item:hover .user-img {
      border-color: var(--accent-color);
      transform: scale(1.05);
    }

    .status-indicator {
      position: absolute;
      bottom: 0;
      right: 0;
      width: 15px;
      height: 15px;
      border-radius: 50%;
      background-color: var(--success-color);
      border: 2px solid rgba(255, 255, 255, 0.8);
    }

    /* User info */
    .user-info {
      flex: 1;
    }

    .user-name {
      font-weight: 600;
      font-size: 1.1rem;
      color: white;
      margin-bottom: 5px;
    }

    .user-status {
      font-size: 0.85rem;
      color: rgba(255, 255, 255, 0.8);
      font-weight: 300;
    }

    /* Last seen time */
    .last-seen {
      font-size: 0.8rem;
      color: rgba(255, 255, 255, 0.6);
      margin-left: auto;
      padding-left: 15px;
    }

    /* Logout button */
    .logout-btn {
      position: fixed;
      top: 25px;
      right: 25px;
      background: rgba(255, 255, 255, 0.2);
      border: none;
      padding: 10px 20px;
      border-radius: 50px;
      font-weight: 600;
      color: white;
      backdrop-filter: blur(5px);
      -webkit-backdrop-filter: blur(5px);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      z-index: 10;
    }

    .logout-btn:hover {
      background: rgba(255, 255, 255, 0.3);
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .logout-btn i {
      margin-right: 8px;
      transition: transform 0.3s ease;
    }

    .logout-btn:hover i {
      transform: translateX(-3px);
    }

    /* Search bar */
    .search-container {
      width: 90%;
      max-width: 800px;
      margin-bottom: 25px;
      position: relative;
      animation: fadeIn 0.8s ease-out;
    }

    .search-input {
      width: 100%;
      padding: 15px 25px;
      border: none;
      border-radius: 50px;
      background: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(5px);
      -webkit-backdrop-filter: blur(5px);
      color: white;
      font-size: 1rem;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
    }

    .search-input::placeholder {
      color: rgba(255, 255, 255, 0.7);
    }

    .search-input:focus {
      outline: none;
      background: rgba(255, 255, 255, 0.3);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .search-icon {
      position: absolute;
      right: 20px;
      top: 50%;
      transform: translateY(-50%);
      color: rgba(255, 255, 255, 0.7);
    }

    /* Floating action button */
    .fab {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: var(--accent-color);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
      cursor: pointer;
      transition: all 0.3s ease;
      z-index: 10;
    }

    .fab:hover {
      transform: scale(1.1) rotate(90deg);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    }

    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes fadeInDown {
      from {
        opacity: 0;
        transform: translateY(-30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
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

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .header h2 {
        font-size: 1.8rem;
      }
      
      .header, .user-list, .search-container {
        width: 95%;
      }
      
      .user-img {
        width: 50px;
        height: 50px;
      }
      
      .logout-btn {
        top: 15px;
        right: 15px;
        padding: 8px 15px;
        font-size: 0.9rem;
      }
      
      .fab {
        width: 50px;
        height: 50px;
        font-size: 1.3rem;
        bottom: 20px;
        right: 20px;
      }
    }
  </style>
</head>
<body>
  <a href="<?= site_url('logout') ?>" class="logout-btn">
    <i class="fas fa-sign-out-alt"></i> Logout
  </a>

  <div class="dashboard-container">
    <div class="header">
      <h2>👋 Welcome, <?= esc(session()->get('user_name')) ?></h2>
      <p class="mt-2">Connect with your friends and colleagues</p>
    </div>

    <div class="search-container">
      <input type="text" class="search-input" placeholder="Search contacts...">
      <i class="fas fa-search search-icon"></i>
    </div>

    <div class="user-list">
      <?php foreach ($users as $user): ?>
        <div class="user-item">
          <a href="<?= site_url('chat/' . $user['id']) ?>" class="text-decoration-none d-flex align-items-center w-100">
            <div class="user-img-container">
              <img src="<?= base_url('uploads/users/' . $user['photo']) ?>" alt="Profile" class="user-img">
              <span class="status-indicator"></span>
            </div>
            <div class="user-info">
              <div class="user-name"><?= esc($user['first_name'] . ' ' . $user['last_name']) ?></div>
              <div class="user-status"><?= $user['status'] ?? 'Online' ?></div>
            </div>
            <div class="last-seen"><?= $user['last_seen'] ?? 'Active now' ?></div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="fab">
    <i class="fas fa-plus"></i>
  </div>

  <script>
    // Search functionality
    document.querySelector('.search-input').addEventListener('input', function(e) {
      const searchTerm = e.target.value.toLowerCase();
      const userItems = document.querySelectorAll('.user-item');
      
      userItems.forEach(item => {
        const userName = item.querySelector('.user-name').textContent.toLowerCase();
        if (userName.includes(searchTerm)) {
          item.style.display = 'flex';
        } else {
          item.style.display = 'none';
        }
      });
    });

    // FAB click handler (you can add your own functionality)
    document.querySelector('.fab').addEventListener('click', function() {
      alert('Add new chat functionality would go here!');
    });

    // Add animation to user items on load
    document.addEventListener('DOMContentLoaded', function() {
      const userItems = document.querySelectorAll('.user-item');
      userItems.forEach((item, index) => {
        item.style.animation = `fadeInUp 0.5s ease-out ${index * 0.1}s forwards`;
        item.style.opacity = '0';
      });
    });
  </script>
</body>
</html>
