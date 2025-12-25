<table class="table">
    <thead>
        <tr>
            <th>Month</th>
            <th>Book Title</th>
            <th>Copies Sold</th>
            <th>Royalty Rate</th>
            <th>Amount Due</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $royalties = $db->query("SELECT r.*, b.title 
                                FROM royalty_payments r
                                JOIN books b ON r.book_id = b.book_id
                                WHERE r.author_id = '$author_id'
                                ORDER BY r.sale_period_start DESC");
        
        while($row = $royalties->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . date('M Y', strtotime($row['sale_period_start'])) . "</td>";
            echo "<td>{$row['title']}</td>";
            echo "<td>{$row['copies_sold']}</td>";
            echo "<td>{$row['royalty_rate']}%</td>";
            echo "<td>RM " . number_format($row['amount_due'], 2) . "</td>";
            
            // Color code the status
            $status_color = [
                'pending' => 'warning',
                'processing' => 'info', 
                'paid' => 'success',
                'cancelled' => 'danger'
            ];
            echo "<td><span class='badge bg-{$status_color[$row['payment_status']]}'>
                  {$row['payment_status']}</span></td>";
            
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

<!-- Simple Summary -->
<div class="alert alert-info">
    <strong>Total Pending: </strong> RM <?= $total_pending ?><br>
    <strong>Total Paid: </strong> RM <?= $total_paid ?><br>
    <strong>Next Payment Date: </strong> 15th of next month
</div>