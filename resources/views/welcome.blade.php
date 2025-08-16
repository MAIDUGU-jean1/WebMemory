<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>WebMemory - Save & Organize Your Links</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
  </head>
  <body>
    <!-- Auth Modal -->
    <div class="auth-modal" id="authModal">
      <div class="auth-container">
        <span class="close-btn" id="closeAuth">&times;</span>
        <div class="auth-tabs">
          <button class="tab-btn active" id="loginTab">Login</button>
          <button class="tab-btn" id="registerTab">Register</button>
        </div>

        <div class="auth-content" id="loginForm">
          <h2>Welcome Back!</h2>
          <form class="auth-form" action="{{ route('login') }}" method="POST">
            @csrf
            <div class="input-group">
              <label for="loginEmail">Email</label>
              <input
                type="email"
                id="loginEmail"
                placeholder="Enter your email"
                name="email"
              />
            </div>
            <div class="input-group">
              <label for="loginPassword">Password</label>
              <input
                type="password"
                id="loginPassword"
                placeholder="Enter your password"
                name="password"
              />
            </div>
            <button type="submit" class="btn-primary">Login</button>
          </form>
        </div>

        <div class="auth-content hidden" id="registerForm">
          <h2>Create Account</h2>
          <form class="auth-form" method="POST" action="{{ route('register') }}" >
            @csrf
            <div class="input-group">
              <label for="registerName">Name</label>
              <input
                type="text"
                id="registerName"
                placeholder="Enter your name"
                name="name"
              />
            </div>
            
            <div class="input-group">
              <label for="registerEmail">Email</label>
              <input
                type="email"
                id="registerEmail"
                placeholder="Enter your email"
                name="email"
              />
            </div>
            <div class="input-group">
              <label for="registerPassword">Password</label>
              <input
                type="password"
                id="registerPassword"
                placeholder="Create a password"
                name="password"
              />
            </div>
            <div class="input-group">
              <label for="confirmPassword">Confirm Password</label>
              <input
                type="password"
                id="confirmPassword"
                placeholder="Confirm your password"
                name="password_confirmation"
              />
            </div>
            <button type="submit" class="btn-primary">Register</button>
          </form>
        </div>
      </div>
    </div>

    <!-- Main App -->
    <div class="app-container">
      <!-- Header -->
      <header class="app-header">
        <div class="header-left">
          <h1 class="logo">WebMemory</h1>
          <p class="tagline">
            Save, organize and remember your important links
          </p>
        </div>
       
          <div class="header-right">
            @guest
            <p>Welcome to WebMemory kindly register to start using </p>
            @endguest
             @auth
          <button class="btn-secondary" id="importBtn">
            <i class="fas fa-file-import"></i> Import
          </button>
          <button class="btn-secondary" id="exportBtn">
            <i class="fas fa-file-export"></i> Export
          </button>
          <button class="btn-primary" id="addLinkBtn" >
            <i class="fas fa-plus"></i> Add Link
          </button>
            <form action="{{ route('logout') }}" method="POST" class="btn-primary">
               @csrf
                <button type="submit" style="background:none; border:none; color:inherit; cursor:pointer;">
                  <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>

          @endauth
          @guest
            <div class="user-avatar" id="userAvatar">
            <i class="fas fa-user"></i>
          </div>
          @endguest
          
          </div>
        
        
      </header>

      <!-- Search Bar -->
      <div class="search-container">
        <div class="search-box">
          <i class="fas fa-search"></i>
          <input
              type="text"
              id="searchInput"
              placeholder="Search by title..."
              autocomplete="off"
              data-search-url="{{ route('links.search') }}"
            >
          <button class="btn-primary">Search</button>
        </div>
       
        </div>
        <div class="filter-options">
          <select id="projectFilter">
            <option value="">All Projects</option>
            <option value="work">Work</option>
            <option value="personal">Personal</option>
            <option value="learning">Learning</option>
          </select>
          <select id="sortFilter">
            <option value="newest">Newest First</option>
            <option value="oldest">Oldest First</option>
            <option value="title">By Title</option>
          </select>
        </div>
      </div>

        @if(session('success'))
          <div style="color: green; text-align: center; margin: 10px;">
              {{ session('success') }}
          </div>
        @endif
        @if($errors->any())
          <div class="alert alert-danger">
              <ul>
                  @foreach($errors->all() as $error)
                      <li style="color: red;">{{ $error }}</li>
                  @endforeach
              </ul>
          </div>
        @endif

      <!-- Main Content -->
      <main class="main-content">
        
        <!-- Stats Cards -->
        <div class="stats-container">
          <div class="stat-card">
            <div class="stat-icon blue">
              <i class="fas fa-link"></i>
            </div>
            <div class="stat-info">
              <h3>{{ $CountLink }}</h3>
              <p>Total Links</p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon light-blue">
              <i class="fas fa-folder"></i>
            </div>
            <div class="stat-info">
              <h3>{{ $CountLink }}</h3>
              <p>Projects</p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon dark-blue">
              <i class="fas fa-star"></i>
            </div>
            <div class="stat-info">
              <h3>36</h3>
              <p>Favorites</p>
            </div>
          </div>
        </div>

        <!-- Links Grid -->
        <!-- Replace the links-grid section in your existing HTML with this: -->
        <div class="main-content">
          <!-- Stats Cards (unchanged) -->
          <div class="stats-container">
            <!-- ... existing stats cards ... -->
          </div>

          <!-- In your Blade template -->
          <div class="links-grid">
          <div id="linksContainer">
            @include('_items', ['links' => $links ?? []])
          </div>
        </div>
        </div>
      </main>
    </div>

    <!-- Add Link Modal -->
    <div class="modal" id="addLinkModal">
      <div class="modal-content">
        <span class="close-btn" id="closeModal">&times;</span>
        <h2>Add New Link</h2>
        <form id="addLinkForm" action="{{ Route('links.store') }}" method="POST">
          @csrf
          <div class="form-group">
            <label for="linkTitle">Title*</label>
            <input
              type="text"
              id="linkTitle"
              placeholder="Enter link title"
              required
              name="title"
            />
          </div>
          <div class="form-group">
            <label for="linkUrl">URL*</label>
            <input
              type="url"
              id="linkUrl"
              placeholder="https://example.com"
              name="url"
              required
            />
          </div>
          <div class="form-group">
            <label for="linkProject">Project</label>
            <input
              type="text"
              id="linkProject"
              name="project"
              placeholder="Work, Personal, Learning..."
            />
          </div>
          <div class="form-group">
            <label for="linkDescription">Description</label>
            <textarea
              id="linkDescription"
              name="description"
              rows="3"
              placeholder="Add some notes about this link..."
            ></textarea>
          </div>
          <div class="form-actions">
            <button type="button" class="btn-secondary" id="cancelAddLink">
              Cancel
            </button>
            <button type="submit" class="btn-primary">Save Link</button>
          </div>
        </form>
      </div>
    </div>

    

    <!-- Import/Export Modal -->
    <div class="modal" id="importExportModal">
      <div class="modal-content">
        <span class="close-btn" id="closeImportExport">&times;</span>
        <div class="import-export-tabs">
          <button class="tab-btn active" id="importTab">Import</button>
          <button class="tab-btn" id="exportTab">Export</button>
        </div>

        <div class="import-export-content" id="importContent">
          <h2>Import Links from CSV</h2>
          <div class="file-upload">
            <input type="file" id="csvFile" accept=".csv" />
            <label for="csvFile" class="file-upload-label">
              <i class="fas fa-cloud-upload-alt"></i>
              <span>Choose CSV file or drag it here</span>
            </label>
          </div>
          <div class="import-preview hidden" id="importPreview">
            <h4>Preview (5 of 23 links)</h4>
            <div class="preview-table">
              <table>
                <thead>
                  <tr>
                    <th>Title</th>
                    <th>URL</th>
                    <th>Project</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>React Documentation</td>
                    <td>reactjs.org/docs</td>
                    <td>Learning</td>
                  </tr>
                  <tr>
                    <td>Project Board</td>
                    <td>trello.com/b/123</td>
                    <td>Work</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <button class="btn-primary">Complete Import</button>
          </div>
        </div>

        <div class="import-export-content hidden" id="exportContent">
          <h2>Export Links to CSV</h2>
          <div class="export-options">
            <div class="option-group">
              <label>Export Selection:</label>
              <div class="radio-group">
                <label>
                  <input type="radio" name="exportScope" value="all" checked />
                  All links
                </label>
                <label>
                  <input type="radio" name="exportScope" value="filtered" />
                  Current filtered view
                </label>
                <label>
                  <input type="radio" name="exportScope" value="selected" />
                  Selected links only
                </label>
              </div>
            </div>
            <div class="option-group">
              <label>Fields to Include:</label>
              <div class="checkbox-group">
                <label>
                  <input
                    type="checkbox"
                    name="exportFields"
                    value="title"
                    checked
                  />
                  Title
                </label>
                <label>
                  <input
                    type="checkbox"
                    name="exportFields"
                    value="url"
                    checked
                  />
                  URL
                </label>
                <label>
                  <input
                    type="checkbox"
                    name="exportFields"
                    value="project"
                    checked
                  />
                  Project
                </label>
                <label>
                  <input
                    type="checkbox"
                    name="exportFields"
                    value="description"
                  />
                  Description
                </label>
                <label>
                  <input type="checkbox" name="exportFields" value="date" />
                  Date Added
                </label>
              </div>
            </div>
          </div>
          <button class="btn-primary">Download CSV</button>
        </div>
      </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
  </body>
</html>
