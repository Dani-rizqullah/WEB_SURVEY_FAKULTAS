<h1>New Complaint Received</h1>

<p><strong>Name:</strong> {{ $complaintData['fullName'] ?? 'No name provided' }}</p>
<p><strong>Email:</strong> {{ $complaintData['email'] ?? 'No email provided' }}</p>
<p><strong>Phone:</strong> {{ $complaintData['phone'] ?? 'No phone number provided' }}</p>
<p><strong>Message:</strong></p>
<p>{{ $complaintData['message'] ?? 'No message provided' }}</p>
