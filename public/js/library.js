$(document).ready(function(){
    $('#loading').show();
    $('#book-cards').hide();
    $('#no-loan').show();

    let token = localStorage.getItem('access_token');
    let userId = localStorage.getItem('user_id');

    $.ajax({
      url: '/api/books',
      type: 'GET',
      dataType: 'json',
      success: function(response){
        console.log(response);

        let html = "";      
        response.data.forEach(function(book){
            html += ` <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <a href="#!"><img class="card-img-top"
                                    src="${book.cover}" alt="${book.judul}" /></a>
                            <div class="card-body">
                                <div class="small text-muted">${book.penerbit}</div>
                                <h2 class="card-title h4">${book.judul}</h2>
                                <p class="card-text">${book.category}</p>
                                <a class="btn ${book.status === 'tersedia' ? 'btn-success' : 'btn-danger'}" href="#!">${book.status}</a>
                            </div>
                        </div>
                        </div>`;
            // form loans

            $('#book_ids').append(
        
                `<option value="${book.id}">${book.judul}</option>`
            );

        }); 
        $('#book-cards').html(html).fadeIn(); 
        $('#loading').hide();
      },
      error: function(xhr, status, error){
        console.error('Error fetching books:', error);
      }
    })

    $.ajax({
      url: '/api/my-loans',
      type: 'GET',
      headers: {
        'Authorization': 'Bearer ' + token
      },
      success: function(response){
        console.log('data loan berhasil di load ->')
        console.log(response);

        let html = "";

        
        response.data.forEach(function(loan){
            // console.log("Loan ID:", loan.id);
            // console.log("Tanggal Pinjam:", loan.loan_date);
            // console.log("Buku:", loan.books);

            html +=`
                <div class="border-start border-primary border-3 ps-3 mb-3">
                      <div class="d-flex justify-content-between align-items-start">
                          <div class="flex-grow-1">
                              <h6 class="mb-1 text-dark">${loan.books[0].judul}</h6>
                              <small class="text-muted">ID: BK001</small>
                          </div>
                          <span class="badge bg-success">Normal</span>
                      </div>
                      <div class="mt-2">
                          <small class="text-muted d-block">
                              <i class="fas fa-calendar-plus me-1"></i>
                              Pinjam: ${loan.loan_date}
                          </small>
                          <small class="text-muted d-block">
                              <i class="fas fa-calendar-check me-1"></i>
                              Jatuh Tempo: ${loan.due_date}
                          </small>
                          <small class="text-success">
                              <i class="fas fa-coins me-1"></i>
                              Denda: Rp ${loan.penalty}
                          </small>
                           <button type="button" class="btn btn-warning btn-lg shadow-lg mx-2 mb-3" onclick="returnLoan(${loan.id})">
                                <i class="bi bi-minus-circle me-2"></i>
                                kembalikan buku
                            </button>
                      </div>
                </div>
            `;
            });

        $('#no-loan').hide();
        $('#loanList').html(html).fadeIn();
        
      },
      error: function(xhr, status, error){
        console.error('Error fetching user loans:', error);
      }
    });

    // form loans

    $('#loanForm').submit(function(e){
      e.preventDefault();

      let selectedBooks = $('#book_ids').val();
      let loanDate = $('#loan_date').val();

      $.ajax({
        url: '/api/create/loan',
        type : 'POST',
        headers: {
          "Authorization": 'Bearer ' + token
        },
        contentType : 'application/json',
        data : JSON.stringify({
          book_ids : selectedBooks,
          user_id : userId,
          loan_date : loanDate
          }),
        success: function(response){
          console.log('Loan created successfully:', response);
          alert('Loan created successfully!');
          location.reload();
        },
        error: function(xhr, status, error){
          console.error('Error creating loan:', status);
          alert('Error creating loan. Please try again.');
        }
      })
    });

    // return books

})
function returnLoan(loanId){
  let token = localStorage.getItem('access_token');
  $.ajax({
    url: `/api/return/loan/${loanId}`,
    type: 'POST',
    headers: {
      "Authorization": 'Bearer ' + token
    },
    success: function(response){
      console.log('Book returned successfully:', response);
      alert('Book returned successfully!');
      location.reload();
    },
    error: function(xhr, status, error){
      console.error('Error returning book:', status);
      alert('Error returning book. Please try again.');
    }
  });
}