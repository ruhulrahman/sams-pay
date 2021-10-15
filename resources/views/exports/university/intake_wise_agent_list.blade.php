<table>
    <thead>
    <tr>
        <th>LIST REF</th>
        <th>BUSINESS NAME</th>
        <th>BANNER ID</th>
        <th>TOTAL STUDENTS</th>
        <th>AUTO VERIFIED</th>
        <th>DISPUTE</th>
        <th>PROJECTED COMM</th>

    </tr>
    </thead>
    <tbody>
    @foreach($agents as $row)
        <tr>
            <td>{{ $row['list_code'] }}</td>
            <td>{{ $row['agent_name'] }}</td>
            <td>{{ $row['agent_code'] }}</td>
            <td>{{ $row['student_total'] }}</td>
            <td>{{ $row['verified_students'] }}/{{ $row['unverified_students'] }}</td>
            <td>0</td>
            <td>0</td>
        </tr>
    @endforeach
    </tbody>
</table>