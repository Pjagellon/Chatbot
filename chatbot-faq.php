<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage FAQs</title>
<link rel="stylesheet" href="../additionals/css/chatbot-admin.css">
<script>
async function loadFAQs() {
  const res = await fetch('../api/get_faq.php');
  const faqs = await res.json();
  const table = document.querySelector("#faqTable tbody");
  table.innerHTML = faqs.map(f => `
    <tr>
      <td>${f.id}</td>
      <td>${f.question}</td>
      <td>${f.answer}</td>
      <td>${f.language}</td>
      <td>${f.date_added}</td>
    </tr>
  `).join('');
}
window.onload = loadFAQs;
</script>
</head>
<body>
  <h1>FAQ Management</h1>
  <table id="faqTable">
    <thead>
      <tr><th>ID</th><th>Question</th><th>Answer</th><th>Language</th><th>Date Added</th></tr>
    </thead>
    <tbody></tbody>
  </table>
</body>
</html>
