<table>
    <thead>
    <tr>
        <th>NAME</th>
        <th>DOB</th>
        <th>UNI REF NO</th>
        <th>COURSE LEVEL</th>
        <th>SUBJECT</th>
        <th>FEES</th>
        <th>COMM</th>
        <th>AGENT</th>
        <th>STUDENT</th>
        <th>IO STATUS</th>

    </tr>
    </thead>
    <tbody>
    @foreach($students as $row)
        <tr>
            <td>{{ $row['student_name'] }}</td>
            <td>{{ $row['student_dob'] }}</td>
            <td>{{ $row['uni_ref_no'] }}</td>

            <td>
                @if(!empty($row['course_level']))
                    {{ $row['course_level']->name }}
                @else
                    N/A
                @endif
                
            </td>
            <td>{{ $row['subject'] }}</td>
            <td>{{ $row['commissionable_tuition_fee'] }}</td>
            <td>{{ $row['commission'] }}</td>
            <td>
                @if(!empty($row['related_tagged_status']))
                    {{ $row['related_tagged_status']->name }}
                @else
                    N/A
                @endif
                
            </td>
            <td>
                @if(!empty($row['related_student_enrollment_status']))
                    {{ $row['related_student_enrollment_status']->name }}
                @else
                    N/A
                @endif
                
            </td>
            <td>
                @if(!empty($row['related_io_status']))
                    {{ $row['related_io_status']->name }}
                @else
                    N/A
                @endif
                
            </td>
        </tr>
    @endforeach
    </tbody>
</table>