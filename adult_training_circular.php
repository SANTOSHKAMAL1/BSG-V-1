<?php
	include_once "app/scouts_guides_config_file/scouts_guides_constant.php";
	include_once "app/scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "app/scouts_guides_library_file/scouts_guides_user.php";
	$fetchCircularObj = new User();
	$fetchCircular = $fetchCircularObj->fetchCircular(); 
	
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
    <?php include_once "includes/head.php"; ?>
</head>
<style>
body {
  font-family: Arial;
  padding: 20px;
}

.controls {
  margin-bottom: 10px;
  display: flex;
  justify-content: space-between;
}

select, input {
  padding: 5px;
}

table {
  width: 100%;
  border-collapse: collapse;
}

table, th, td {
  border: 1px solid #ccc;
}

th, td {
  padding: 8px;
  text-align: left;
}

th {
  background-color: #f4f4f4;
  cursor: pointer;
}

th.active {
  background-color: #007bff;
  color: #fff;
}

tr:hover {
  background-color: #f1f1f1;
}

.pagination {
    margin-top: 16px;
    width: 19%;
}

button {
  padding: 5px 10px;
  margin-right: 5px;
  cursor: pointer;
}

button:disabled {
  cursor: not-allowed;
  opacity: 0.5;
}
.pagination-container {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 12px;
  margin-top: 20px;
}

.page-btn {
  background: #007bff;
  color: #fff;
  border: none;
  padding: 8px 16px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 14px;
  transition: 0.3s;
}

.page-btn:hover {
  background: #0056b3;
  transform: translateY(-2px);
}

.page-btn:disabled {
  background: #ccc;
  cursor: not-allowed;
  transform: none;
}

.page-info {
  font-weight: 600;
  color: #333;
  font-size: 14px;
  padding: 6px 12px;
  background: #f4f4f4;
  border-radius: 5px;
}

td:hover {
  background: #dea70e40; 
}

</style>

<body>
    
    <?php include_once "includes/header.php"; ?>
    
    <!-- Common Banner Area -->
    <section id="common_banner" style="padding:0px !important;">
        <img src="assets/img/section_banner_general.webp" width="100%" />
    </section>
    <p>&nbsp;</p>
     <section id="top_testinations">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="section_heading_center" style="padding-bottom:7px;">
                        <h2 style="color:#164b88; padding-bottom:3px; text-align:left;">Adult Training Circular</h2>
                        <p style="font-weight:bold;text-align:left;">Adult Training Program Circular Bharath Scouts and Guides Karnataka</p>
                    </div>
                </div>
               <div class="controls"> 
                  <div>
                    Show:
                    <select id="rowsPerPage">
                      <option value="10">10</option>
                      <option value="25">25</option>
                      <option value="50">50</option>
                      <option value="100">100</option>
                    </select>
                  </div>
                
                  <input type="text" id="searchBox" placeholder="Search...">
                </div>
                
                <table>
                  <thead>
                    <tr>
                       <th>SL NO</th>
                      <th id="nameHeader" onclick="sortTable()">Circular</th>
                      <th>Published On</th>
                    </tr>
                  </thead>
                  <tbody id="tableBody"></tbody>
                </table>
                
                <div class="pagination-container">
                  <button class="page-btn" onclick="prevPage()">← Prev</button>
                  <span id="pageInfo" class="page-info"></span>
                  <button class="page-btn" onclick="nextPage()">Next →</button>
                </div>
            </div>
        </div>
    </section>
    <?php include_once "includes/footer.php"; ?>
    
    <script>
        const data = <?php
        $filtered = array_values(array_filter($fetchCircular, function($r){
          return $r['circular_name'] == 'Adult training';
        }));
        
        echo json_encode(array_map(function($i, $r){
          return [
            "id" => $i + 1,
            "name" => $r['description'], // text
            "file" => $r['circular'],    // file path
            "date" => $r['published_on']
          ];
        }, array_keys($filtered), $filtered));
        ?>;
        
        let currentPage = 1;
        let rowsPerPage = 10;
        let sortAsc = true;
        let filteredData = [...data];
        
        const tableBody = document.getElementById("tableBody");
        const pageInfo = document.getElementById("pageInfo");
        const rowsSelect = document.getElementById("rowsPerPage");
        const searchBox = document.getElementById("searchBox");
        const nameHeader = document.getElementById("nameHeader");
        
        // Rows dropdown
        rowsSelect.onchange = () => {
          rowsPerPage = parseInt(rowsSelect.value);
          currentPage = 1;
          displayTable();
        };
        
        // Search
        searchBox.onkeyup = () => {
          const val = searchBox.value.toLowerCase();
        
          filteredData = data.filter(d =>
            d.name.toLowerCase().includes(val) ||
            d.date.toLowerCase().includes(val)
          );
        
          currentPage = 1;
          displayTable();
        };
        
        // Sort
        function sortTable() {
          sortAsc = !sortAsc;
        
          filteredData.sort((a, b) =>
            sortAsc
              ? a.name.localeCompare(b.name)
              : b.name.localeCompare(a.name)
          );
        
          nameHeader.classList.toggle("active");
          displayTable();
        }
        
        // Display table
        function displayTable() {
          tableBody.innerHTML = "";
        
          let start = (currentPage - 1) * rowsPerPage;
          let end = start + rowsPerPage;
        
          filteredData.slice(start, end).forEach(d => {
            tableBody.innerHTML += `
              <tr>
                <td>${d.id}</td>
                <td>
                  <a href="app/circular/${d.file}" download>
                    ${d.name.toUpperCase()}
                  </a>
                </td>
                <td>${d.date}</td>
              </tr>`;
          });
        
          let totalPages = Math.ceil(filteredData.length / rowsPerPage);
          pageInfo.innerText = `Page ${currentPage} of ${totalPages}`;
        }
        
        // Pagination
        function nextPage() {
          if (currentPage < Math.ceil(filteredData.length / rowsPerPage)) {
            currentPage++;
            displayTable();
          }
        }
        
        function prevPage() {
          if (currentPage > 1) {
            currentPage--;
            displayTable();
          }
        }
        
        // Initial load
        displayTable();
    </script>
    <script src="assets/js/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap js -->
    <script src="assets/js/bootstrap.bundle.js"></script>
    <!-- Meanu js -->
    <script src="assets/js/jquery.meanmenu.js"></script>
    <!-- Range js -->
    <script src="assets/js/nouislider.min.js"></script>
    <script src="assets/js/wNumb.js"></script>
    <!-- owl carousel js -->
    <script src="assets/js/owl.carousel.min.js"></script>
    <!-- wow.js -->
    <script src="assets/js/wow.min.js"></script>
    <!-- Custom js -->
    <script src="assets/js/custom.js"></script>
    <script src="assets/js/add-form.js"></script>
    <script src="assets/js/form-dropdown.js"></script>
   
</body>
</html>