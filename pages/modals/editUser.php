<!-- Modal for editing user details -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserLabel" aria-hidden="true">
    <!-- Centered modal dialog of large size -->
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <!-- Modal header containing the title and close button -->
            <div class="modal-header">
                <h5 class="modal-title" id="editUserLabel">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Modal body containing the form to edit user details -->
            <div class="modal-body">
                <!-- Form for editing user details, uses POST method and validates input before submission -->
                <form class="row g-3" action="../php/editUser.php" method="POST">
                    <!-- Input field for the user's ID (hidden) -->
                    <div class="col-md-6 d-none">
                        <label for="editId" class="form-label">ID</label>
                        <input type="number" class="form-control" id="editId" name="editId" required />
                    </div>
                    <!-- Input field for the user's name -->
                    <div class="col-md-6">
                        <label for="editName" class="form-label">Name</label>
                        <input type="text" class="form-control" id="editName" name="editName" required />
                    </div>
                    <!-- Dropdown to select the branch -->
                    <div class="col-md-6">
                        <label for="editBranch" class="form-label">Branch</label>
                        <select id="editBranch" name="editBranch" class="form-select" required>
                            <option value="N/A" selected disabled>Choose...</option>
                            <option value="Angeles">Angeles</option>
                            <option value="Bacolod">Bacolod</option>
                            <option value="Batangas">Batangas</option>
                            <option value="Cabanatuan">Cabanatuan</option>
                            <option value="Cagayan De Oro">Cagayan De Oro</option>
                            <option value="Cebu">Cebu</option>
                            <option value="Cavite">Cavite</option>
                            <option value="Davao">Davao</option>
                            <option value="Dumaguete">Dumaguete</option>
                            <option value="Gensan">Gensan</option>
                            <option value="Iloilo">Iloilo</option>
                            <option value="La Union">La Union</option>
                            <option value="Laguna">Laguna</option>
                            <option value="Main Office">Main Office</option>
                            <option value="Naga">Naga</option>
                            <option value="Subic">Subic</option>
                            <option value="Tacloban">Tacloban</option>
                            <option value="Zamboanga">Zamboanga</option>
                        </select>
                    </div>
                    <!-- Input field for the email address -->
                    <div class="col-md-6">
                        <label for="editEmailAddress" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="editEmailAddress" name="editEmailAddress" />
                    </div>
                    <!-- Input field for the contact number -->
                    <div class="col-md-6">
                        <label for="editContactNo" class="form-label">Contact No.</label>
                        <input type="text" class="form-control" id="editContactNo" name="editContactNo" />
                    </div>
                    <!-- Input field for the username -->
                    <div class="col-md-6">
                        <label for="editUsername" class="form-label">Username</label>
                        <input type="text" class="form-control" id="editUsername" name="editUsername" required />
                    </div>
                    <!-- Input field for the password with show/hide functionality -->
                    <div class="col-md-6">
                        <label for="editPassword" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="editPassword" name="editPassword" />
                            <button class="btn btn-outline-secondary" type="button" id="showEditPasswordBtn" onmousedown="showPassword()" onmouseup="hidePassword()">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <!-- Dropdown to select the department -->
                    <div class="col-md-6">
                        <label for="editDepartment" class="form-label">Department</label>
                        <select id="editDepartment" name="editDepartment" class="form-select" required>
                            <option value="N/A" selected disabled>Choose...</option>
                            <option value="Sales">Sales</option>
                            <option value="OP Sales - PP">OP Sales - PP</option>
                            <option value="OP Sales - MFP/RISO">OP Sales - MFP/RISO</option>
                            <option value="OP Consumables">OP Consumables</option>
                            <option value="IT">IT</option>
                        </select>
                    </div>
                    <!-- Dropdown to select the category -->
                    <div class="col-md-6">
                        <label for="editCategory" class="form-label">Category</label>
                        <select id="editCategory" name="editCategory" class="form-select" required>
                            <option value="N/A" selected disabled>Choose...</option>
                            <option value="User">User</option>
                            <option value="Manager">Manager</option>
                            <option value="VP">VP</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>
                    <!-- Dropdown to select the sub-department -->
                    <div class="col-md-6">
                        <label for="editSubDepartment" class="form-label">Sub Department</label>
                        <select id="subDepartment" name="subDepartment" class="form-select">
                            <option value="N/A" selected disabled>Choose...</option>
                            <option value="BRANCH - ANGELES">BRANCH - ANGELES</option>
                            <option value="BRANCH - BACOLOD">BRANCH - BACOLOD</option>
                            <option value="BRANCH - BATANGAS">BRANCH - BATANGAS</option>
                            <option value="BRANCH - CABANATUAN">BRANCH - CABANATUAN</option>
                            <option value="BRANCH - CAGAYAN DE ORO">BRANCH - CAGAYAN DE ORO</option>
                            <option value="BRANCH - CAVITE">BRANCH - CAVITE</option>
                            <option value="BRANCH - CEBU">BRANCH - CEBU</option>
                            <option value="BRANCH - DAVAO">BRANCH - DAVAO</option>
                            <option value="BRANCH - DUMAGUETE">BRANCH - DUMAGUETE</option>
                            <option value="BRANCH - GENERAL SANTOS">BRANCH - GENERAL SANTOS</option>
                            <option value="BRANCH - GENSAN">BRANCH - GENSAN</option>
                            <option value="BRANCH - ILOILO">BRANCH - ILOILO</option>
                            <option value="BRANCH - LA UNION">BRANCH - LA UNION</option>
                            <option value="BRANCH - LAGUNA">BRANCH - LAGUNA</option>
                            <option value="BRANCH - MAIN OFFICE">BRANCH - MAIN OFFICE</option>
                            <option value="BRANCH - METRO MANILA">BRANCH - METRO MANILA</option>
                            <option value="BRANCH - NAGA">BRANCH - NAGA</option>
                            <option value="BRANCH - SUBIC">BRANCH - SUBIC</option>
                            <option value="BRANCH - TACLOBAN">BRANCH - TACLOBAN</option>
                            <option value="BRANCH - ZAMBOANGA">BRANCH - ZAMBOANGA</option>
                        </select>
                    </div>
                    <!-- Dropdown to select the role -->
                    <div class="col-md-6">
                        <label for="editRole" class="form-label">Role</label>
                        <select id="editRole" name="editRole" class="form-select">
                            <option value="N/A" selected disabled>Choose...</option>
                            <option value="User">User</option>
                            <option value="Team Leader">Team Leader</option>
                            <option value="Manager">Manager</option>
                            <option value="Account Executive">Account Executive</option>
                            <option value="Senior Manager">Senior Manager</option>
                            <option value="General Manager">General Manager</option>
                            <option value="Sales Executive">Sales Executive</option>
                            <option value="Sales Executive (Supervisor)">Sales Executive (Supervisor)</option>
                            <option value="Assistant Manager">Assistant Manager</option>
                            <option value="Branch Admin">Branch Admin</option>
                            <option value="Customer Service Officer">Customer Service Officer</option>
                        </select>
                    </div>
                    <!-- Dropdown to select if the password should be changed -->
                    <div class="col-md-6">
                        <label for="editPasswordChange" class="form-label">Change Password?</label>
                        <select id="editPasswordChange" name="editPasswordChange" class="form-select" required>
                            <option value="N/A" selected disabled>Choose...</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    <!-- Toggle for Call Edit Access -->
                    <div class="col-md-6 d-flex align-items-center mt-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="editCallEditAccess" name="editCallEditAccess" value="1">
                            <label class="form-check-label" for="editCallEditAccess">With Call Edit Access</label>
                        </div>
                    </div>
                    <!-- Submit button to edit the user details -->
                    <div class="col-12">
                        <button name="editUser" id="editUser" type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>