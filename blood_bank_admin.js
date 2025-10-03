document.addEventListener('DOMContentLoaded', () => {
    const employees = [
        { name: 'John Smith', email: 'j.smith@citygeneral.org', position: 'Technician' },
        { name: 'Lisa Chen', email: 'l.chen@citygeneral.org', position: 'Logistics Coordinator' },
        { name: 'Michael Brown', email: 'm.brown@citygeneral.org', position: 'Phlebotomist' }
    ];
    const tableBody = document.getElementById('employees-table-body');
    employees.forEach(employee => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${employee.name}</td>
            <td>${employee.email}</td>
            <td>${employee.position}</td>
        `;
        tableBody.appendChild(row);
    });
    document.getElementById('addNewEmployee').addEventListener('click', (event) => {
        event.preventDefault();
        alert('This would open a form to add a new employee.');
    });
});