<table>
    <thead>
    <tr>
        <th>Name</th>
        <th>DOB</th>
        <th>Uni Ref</th>
        <th>Subject</th>
        <th>Course Level</th>
        <th>Intake</th>
        <th>Tuition Fee</th>
        <th>Commission</th>
    </tr>
    </thead>
    <tbody>
    @foreach($students as $row)
        <tr>
            <td>{{ $row->first_name.' '.$row->last_name }}</td>
            <td>{{ date("d M Y", strtotime($row->dob)) }}</td>
            <td>{{ $row->uni_ref_no }}</td>
            <td>{{ $row->subject }}</td>
            <td>{{ $row->course_level_data->name ?? 'N/A' }}</td>
            <td>{{ $row->intake->start_date ?? 'N/A' }}</td>
            <td>{{ $row->tuition_fee }}</td>
            <td>20.00</td>
        </tr>
    @endforeach
    </tbody>
</table>