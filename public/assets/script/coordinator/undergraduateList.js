// Initialize DataTable for the first table
let nonSvTable = new DataTable("#non-sv-table", {
  select: true, // Enables row selection
});
  
// Initialize DataTable for the second table
let allStudentTable = new DataTable("#all-student-id", {
  paging: true, // Enables pagination
  searching: true, // Enables search
});
