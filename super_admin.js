document.addEventListener('DOMContentLoaded', () => {
    const organizations = [
        { name: 'City General Blood Bank', adminEmail: 'sarah.jones@citygeneral.org', status: 'Active' },
        { name: 'National Red Cross Center', adminEmail: 'david.lee@redcross.org', status: 'Active' },
        { name: 'District Hospital', adminEmail: 'm.ali@districthosp.org', status: 'Pending Activation' }
    ];
    const tableBody = document.getElementById('orgs-table-body');
    organizations.forEach(org => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${org.name}</td>
            <td>${org.adminEmail}</td>
            <td class="${org.status === 'Active' ? 'status-active' : ''}">${org.status}</td>
        `;
        tableBody.appendChild(row);
    });
    document.getElementById('addNewOrg').addEventListener('click', (event) => {
        event.preventDefault();
        alert('This would open a form to add a new organization.');
    });
});