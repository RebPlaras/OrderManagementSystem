document.addEventListener('DOMContentLoaded', () => {
    const reportsTableBody = document.getElementById('reports-table-body');
    const filterBtn = document.getElementById('filter-btn');
    const printPdfBtn = document.getElementById('print-pdf-btn');
    const totalSumElem = document.getElementById('total-sum');

    const fetchReports = async (startDate = null, endDate = null) => {
        let url = '../api/reports.php';
        if (startDate && endDate) {
            url += `?start_date=${startDate}&end_date=${endDate}`;
        }

        const response = await fetch(url);
        const orders = await response.json();

        reportsTableBody.innerHTML = '';
        let totalSum = 0;

        orders.forEach(order => {
            const row = document.createElement('tr');

            row.innerHTML = `
                <td class="border px-4 py-2">${order.id}</td>
                <td class="border px-4 py-2">${order.total_amount}</td>
                <td class="border px-4 py-2">${order.paid_amount}</td>
                <td class="border px-4 py-2">${order.change_amount}</td>
                <td class="border px-4 py-2">${order.cashier}</td>
                <td class="border px-4 py-2">${order.date_added}</td>
            `;

            reportsTableBody.appendChild(row);
            totalSum += parseFloat(order.total_amount);
        });

        totalSumElem.textContent = totalSum.toFixed(2);
    };

    filterBtn.addEventListener('click', () => {
        const startDate = document.getElementById('start_date').value;
        const endDate = document.getElementById('end_date').value;

        if (startDate && endDate) {
            fetchReports(startDate, endDate);
        }
    });

    printPdfBtn.addEventListener('click', () => {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        doc.autoTable({
            head: [['Order ID', 'Total Amount', 'Paid Amount', 'Change', 'Cashier', 'Date']],
            body: Array.from(reportsTableBody.rows).map(row => Array.from(row.cells).map(cell => cell.textContent))
        });

        doc.save('reports.pdf');
    });

    fetchReports();
});