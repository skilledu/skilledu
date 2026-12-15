
    const path = window.location.pathname.toLowerCase();

    // Check if URL path contains at least 3-character keyword related to certificate
    const redirectKeywords = ['cer', 'certi', 'cat', 'ate', 'tifi'];
    for (let keyword of redirectKeywords) {
      if (path.includes(keyword) && path !== '/certificate.html') {
        window.location.href = "certificate-detail.php";
        break;
      }
    }
  