<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>The RuMa | Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/admin_dashboard.css') }}">
</head>
<body>
    <div class="wrapper">
        <div class="sidebar">
            <div class="logo-container">
                <img src="assets/logo.png" alt="Logo" class="nav-logo-img">
                <div class="logo-text-wrapper">
                    <h2 class="gold-text" style="margin: 0; line-height: 1.2; font-size: 24px; letter-spacing: 3px; font-weight: bold;">THE RUMA</h2>
                    <span style="color: #c5a059; font-size: 10px; letter-spacing: 2px; text-transform: uppercase;">HOTEL AND RESIDENCES</span>
                </div>
            </div>
            <div class="admin-badge" >Role : System Administrator</div>
            <ul class="menu-list">
                <li class="menu-item">Staff Management</li>
                <a href="{{ route('logout') }}" id="menuLogout" style="text-decoration:none;">
                    <li class="menu-item menu-item-logout" style="margin-top: 40px; color: #ff4500;">🚪 Logout</li>
                </a>
            </ul>
        </div>
        
        <div class="main-content">
            <h1 class="content-title">Staff Management</h1>
            
            <div class="action-bar">
                <form action="/administrator" method="GET" class="search-wrapper">
                    <div class="search-group">
                        <div class="search-input-wrapper">
                            <span class="search-icon">🔍</span>
                            <input type="text" name="search" id="staffSearchInput" class="search-input" 
                                placeholder="Search by User ID, Username..." value="{{ request('search') }}">
                        </div>
                    </div>
                </form>
                </div>

            <table id="staffTable">
                <thead>
                    <tr>
                        <th>USER ID</th>
                        <th>USERNAME</th>
                        <th>FULL NAME</th>
                        <th>ROLE</th>
                        <th>STATUS</th> 
                        <th>ACTIONS</th>
                    </tr>
                </thead>

                <tbody id="staffTableBody">
                    @foreach($users as $user)
                        <tr class="staff-row">
                            <td class="staff-id">{{ $user->user_id }}</td>
                            <td class="staff-username">{{ $user->username }}</td>
                            <td class="staff-fullname">{{ $user->full_name }}</td>
                            <td>{{ $user->user_role }}</td>
                            
                            <td>
                                @if($user->status == 'approved')
                                    <span style="color: green;">● Approved</span>
                                @else
                                    <span style="color: orange;">○ {{ ucfirst($user->status) }}</span>
                                @endif
                            </td>

                            <td>
                                {{-- Button Approve (Hanya muncul jika pending) --}}
                                @if($user->status == 'pending')
                                    <form action="{{ url('/admin/approve/'.$user->user_id) }}" method="POST" onsubmit="return confirm('Account approved successfully!');">
                                        @csrf
                                        <button type="submit" class="btn-approve">✅</button>
                                    </form>
                                @endif

                                {{-- Button Delete (Untuk semua akaun) --}}
                                <form action="/staff/delete/{{ $user->user_id }}" method="POST" style="display:inline;" 
                                    onsubmit="return confirm('Are you sure you want to delete this user?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-delete" title="Delete Account">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <script>
        document.getElementById('staffSearchInput').addEventListener('keyup', function() {
            let input = this.value.toLowerCase();
            // Mengambil semua baris di dalam tbody yang mempunyai id staffTableBody
            let rows = document.querySelectorAll('#staffTableBody .staff-row');

            rows.forEach(row => {
                // Mengambil teks dari baris (User ID, Username, Full Name)
                let rowText = row.innerText.toLowerCase();

                // Jika teks input ditemui dalam baris, paparkan; jika tidak, sembunyikan
                if (rowText.includes(input)) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        });
    </script>

    <script src="{{ asset('js/admin_dashboard.js') }}"></script>
</body>
<footer style="text-align: center; padding: 20px; font-size: 12px; color: #888; position: fixed; bottom: 0; width: 100%; background-color: #000000; border-top: 1px solid #c5a059;">
    &copy; 2026 The RuMa Hotel and Residences | Developed by Hani Wafiyyah | All rights reserved.
</footer>
</html>