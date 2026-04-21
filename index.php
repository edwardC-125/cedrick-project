<?php include "./includes/conn.php" ?>
<?php include "./includes/indexHeader.php"; ?>

<body>
  <div id="header">
  <div class="container">
    <div class="header-left">
      <div class="logo-container">
        <img src="assets/images/logo.png" alt="logo">
        <h3>Jobizy  </h3>
      </div>
      <nav class="navbar">
        <ul>
          <li><a href="index.php">Home</a> </li>
          <li><a href="findJobs.php">Find Jobs</a></li>
          <li><a href="browseCompanies.php">Browse Companies</a></li>
          <li><a href="">About Us</a></li>
          <li><a href="">Contact Us</a></li>
        </ul>
      </nav>
    </div>

    <div class="navigation header-right">
      <?php
      session_start();
      // Check if the user is logged in
      if (isset($_SESSION['email'])) {
        // User is logged in, display the user's name and dropdown menu
        $username = explode('@', $_SESSION['email'])[0];
        echo '<div class="dropdown">';
        echo '<button class="dropdown-btn">' . 'Hi,  ' . $username . '!' . '</button>';
        echo '<div class="dropdown-content">';
        echo '<a href="dashboard/dashboard.php" class="nav-link"> <i class="fa-solid fa-table-cells-large"></i> Dashboard</a>';
        echo '<a href="dashboard/editProfile.php" class="nav-link"> <i class="fa-solid fa-user"></i> My Profile</a>';
        echo '<a href="process/logout.php" class="nav-link"> <i class="fa-solid fa-power-off"></i> Logout</a>';
        echo '</div>';
        echo '</div>';
      } else {
        // User is not logged in, display the "Sign In" button
        echo '<a href="login.php" class="btn">Sign In</a>';
      }
      ?>
    </div>
  </div>
</div>
  <?php include "./includes/indexChat.php" ?>
  <div id="home-page">
    <!-- Intro Banner -->
    <div class="intro-banner">
      <div class="intro-banner-overlay">
        <div class="intro-banner-content">
          <div class="container  glassmorphism">
            <div class="banner-headline-text-part">
              <h3>Welcome to Our Job Portal</h3>
              <div class="line line-dark"></div>
              <p> Find your dream job. Explore exciting opportunities.</p>
              <div>
                <a href="" class="btn btn-secondary">Browse Job Listings</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Icon Boxes -->
    <section id="icon-boxes">
      <div class="container">
        <div class="icon-boxes-content">
          <div class="upper-side">
            <div class="section-headline-item">
              <h2>How It Works?</h2>
              <div class="line"></div>
              <p class="slogan-text">Discover the Power of Our Job Portal</p>
            </div>
          </div>
          <div class="bottom-side">
            <div class="icon-box">
              <div class="icon-box-circle">
                <div class="icon-box-circle-inner"><i class="fa-solid fa-user-plus"></i></div>
              </div>
              <h3>Create Account</h3>
              <p>Create your account and get access to a world of job opportunities.</p>
            </div>
            <div class="icon-box">
              <div class="icon-box-circle">
                <div class="icon-box-circle-inner"><i class="fa-solid fa-file-arrow-up"></i></i></div>
              </div>
              <h3>Upload Resume</h3>
              <p>Showcase your skills and experience by uploading your resume.</p>
            </div>
            <div class="icon-box">
              <div class="icon-box-circle">
                <div class="icon-box-circle-inner"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
              </div>
              <h3>Search Jobs</h3>
              <p>Find your desired jobs using our advanced search options</p>
            </div>
            <div class="icon-box">
              <div class="icon-box-circle">
                <div class="icon-box-circle-inner"><i class="fa-solid fa-floppy-disk"></i></div>
              </div>
              <h3>Save & Apply</h3>
              <p>Save interesting job listings and apply with ease.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Browse Companies and Browse Jobs -->
    <section>
      <div class="browse-content">
        <div class="left-side">
          <div class="left-side-overlay">
            <div class="left-side-overlay-content">
              <h2>Find Your Browse Companies</h2>
              <div class="line line-dark"></div>
              <p>Explore a wide range of companies and their profiles to find the perfect fit for your career. Discover new opportunities and unlock your potential.</p>
              <a href="" class="btn btn-secondary">Browse Companies </a>
            </div>
          </div>
        </div>
        <div class="right-side">
          <div class="right-side-overlay">
            <div class="right-side-overlay-content">
              <h2>Find Your Browse Jobs</h2>
              <div class="line line-dark"></div>
              <p>Discover exciting job opportunities in various industries. Search through our extensive job listings and take the next step in your career journey.</p>
              <a href="" class="btn btn-secondary">Browse Jobs </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Counters -->
    <section id="counter-boxes">
      <div class="container">
        <div class="counter-boxes-content">
          <div class="upper-side">
            <div class="section-headline-item">
              <h2>Our Success</h2>
              <div class="line"></div>
              <p class="slogan-text">Connecting job seekers and employers, revolutionizing the way people find their dream careers</p>
            </div>
          </div>
          <div class="bottom-side">
            <div class="counter-box">
              <div class="counter-box-circle">
                <div class="counter-box-circle-inner"><i class="fa-solid fa-briefcase"></i></div>
              </div>
              <div class="counter-inner-item">
                <h3>
                  <span class="counter">
                    <?php $sql = "select * from applied_jobposts";
                    $query = $conn->query($sql);
                    echo "<h3>" . $query->num_rows . "</h3>";  ?>
                  </span>
                </h3>
                <p class="counter-title">Jobs</p>
              </div>
            </div>
            <div class="counter-box">
              <div class="counter-box-circle">
                <div class="counter-box-circle-inner"><i class="fa-solid fa-users"></i></div>
              </div>
              <div class="counter-inner-item">
                <h3>
                  <span class="counter">
                    <?php $sql = "select * from users";
                    $query = $conn->query($sql);
                    echo "<h3>" . $query->num_rows . "</h3>"; ?>
                  </span>
                </h3>
                <p class="counter-title">Jobs Candidate</p>
              </div>
            </div>
            <div class="counter-box">
              <div class="counter-box-circle">
                <div class="counter-box-circle-inner"><i class="fa-sharp fa-solid fa-building"></i></div>
              </div>
              <div class="counter-inner-item">
                <h3>
                  <span class="counter">
                    <?php $sql = "select * from company";
                    $query = $conn->query($sql);
                    echo "<h3>" . $query->num_rows . "</h3>"; ?>
                  </span>
                </h3>
                <p class="counter-title">Companies</p>
              </div>
            </div>

          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <div id="footer">
      <!-- Footer Widgets -->
      <?php include 'includes/indexFooterWidgets.php';
      ?>
      <!-- Footer Copyrights -->
      <?php include 'includes/footer.php' ?>
    </div>
  </div>
  <script>

    const chatbotBtn = document.querySelector(".chatbot-btn");
const chatbotCloseBtn = document.querySelector(".close-btn");
const chatArea = document.querySelector(".chatbox");
const chatInput = document.querySelector(".chat-input textarea");
const sendBtn = document.querySelector(".chat-input span");

let messages = null;
const API_KEY = "";
const inputHeight = chatInput.scrollHeight;

// Fallback response system without API
const getFallbackResponse = (userMessage) => {
  const message = userMessage.toLowerCase().trim();
  
  // Greetings
  if (message.match(/^(hi|hello|hey|sup|howdy|greetings)$/)) {
    return "Hi there! How can I help you today? 👋";
  }
  
  // How are you
  if (message.match(/how are you|how's it going|how do you do/)) {
    return "I'm doing great, thanks for asking! How can I assist you? 😊";
  }
  
  // Name questions
  if (message.match(/what is your name|who are you|your name/)) {
    return "I'm your friendly chatbot assistant! I'm here to help answer your questions. 🤖";
  }
  
  // Age questions
  if (message.match(/how old are you|your age/)) {
    return "I'm ageless! I exist purely as code in the digital world. ✨";
  }
  
  // Help requests
  if (message.match(/help|what can you do|how can you help/)) {
    return "I can chat with you, answer basic questions, and have conversations. Feel free to ask me anything! 💬";
  }
  
  // Thanks
  if (message.match(/thank|thanks|appreciate/)) {
    return "You're very welcome! Happy to help! 😊";
  }
  if (message.match(/who is CEO|job giver|boss/)) {
    return "Yes THE CEO of jobzy is Cedrick! 😊";
  }
  
  // Goodbye
  if (message.match(/bye|goodbye|see you|farewell/)) {
    return "Goodbye! Have a wonderful day! Come back anytime! 👋";
  }
  
  // Weather
  if (message.match(/weather|rain|sunny|cloud|temperature/)) {
    return "I don't have access to real-time weather data, but I hope it's nice wherever you are! ☀️";
  }
  
  // Time
  if (message.match(/what time|current time|tell me the time/)) {
    const now = new Date();
    return `The current time is ${now.toLocaleTimeString()}. ⏰`;
  }
  
  // Date
  if (message.match(/what date|today's date|current date/)) {
    const now = new Date();
    return `Today is ${now.toLocaleDateString()}. 📅`;
  }
  
  // Creator questions
  if (message.match(/who created you|who made you|your creator/)) {
    return "I was created by a developer to help answer questions and have conversations! 🚀";
  }
  
  // Jokes
  if (message.match(/joke|funny|make me laugh/)) {
    const jokes = [
      "Why don't scientists trust atoms? Because they make up everything! 😄",
      "What do you call a fake noodle? An impasta! 🍝",
      "Why did the scarecrow win an award? He was outstanding in his field! 🌾",
      "What do you call a bear with no teeth? A gummy bear! 🐻"
    ];
    return jokes[Math.floor(Math.random() * jokes.length)];
  }
  
  // Love
  if (message.match(/i love you|love you|you love me/)) {
    return "Aww, that's so sweet! I'm here to spread positivity and help you! 💖";
  }
  
  // Default response for unknown questions
  return "I'm still learning! For now, I can answer basic questions like greetings, tell you the time/date, share jokes, or just chat. What would you like to talk about? 💭";
};

const chatList = (message, className) => {
  const chatLi = document.createElement("li");
  chatLi.classList.add("chat", className);
  let chatContent =
    className === "outgoing"
      ? "<p></p>"
      : '<span class="icon"><i class="fa-regular fa-envelope"></i></span><p></p>';
  chatLi.innerHTML = chatContent;
  chatLi.querySelector("p").textContent = message;
  return chatLi;
};

const generateResponse = (chatElement) => {
  const API_URL = "https://api.openai.com/v1/chat/completions";
  const messageElement = chatElement.querySelector("p");

  // Check if API key is empty or not provided
  if (!API_KEY || API_KEY === "") {
    // Use fallback responses when no API key
    const fallbackResponse = getFallbackResponse(messages);
    messageElement.textContent = fallbackResponse;
    chatArea.scrollTo(0, chatArea.scrollHeight);
    return;
  }

  const formateOfRequest = {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      Authorization: `Bearer ${API_KEY}`,
    },
    body: JSON.stringify({
      model: "gpt-3.5-turbo",
      messages: [{ role: "user", content: messages }],
    }),
  };

  fetch(API_URL, formateOfRequest)
    .then((res) => res.json())
    .then((data) => {
      if (data.error) {
        // API error (like invalid key or rate limit)
        messageElement.textContent = getFallbackResponse(messages);
      } else {
        messageElement.textContent = data.choices[0].message.content.trim();
      }
    })
    .catch(() => {
      // Network or other errors - use fallback
      messageElement.classList.add("error");
      messageElement.textContent = getFallbackResponse(messages);
    })
    .finally(() => chatArea.scrollTo(0, chatArea.scrollHeight));
};

const handleChat = () => {
  messages = chatInput.value.trim();
  if (!messages) return;

  chatInput.value = "";
  chatInput.style.height = `${inputHeight}px`;

  chatArea.appendChild(chatList(messages, "outgoing"));
  chatArea.scrollTo(0, chatArea.scrollHeight);

  setTimeout(() => {
    const incomingChatLi = chatList("...", "incoming");
    chatArea.appendChild(incomingChatLi);
    chatArea.scrollTo(0, chatArea.scrollHeight);
    generateResponse(incomingChatLi);
  }, 100);
};

chatInput.addEventListener("input", () => {
  chatInput.style.height = `${inputHeight}px`;
  chatInput.style.height = `${chatInput.scrollHeight}px`;
});

sendBtn.addEventListener("click", handleChat);

chatbotBtn.addEventListener("click", () =>
  document.body.classList.toggle("show-chatbot")
);

chatbotCloseBtn.addEventListener("click", () =>
  document.body.classList.remove("show-chatbot")
);

chatInput.addEventListener("keydown", (e) => {
  if (e.key === "Enter" && !e.shiftKey && window.innerWidth > 800) {
    e.preventDefault();
    handleChat();
  }
});
  </script>
</body>

</html>