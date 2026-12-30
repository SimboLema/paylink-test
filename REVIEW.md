

  PART C
  
QN 1. The customer should see payment pending and not failed, The system should also allow the customer to check payment staus.

QN 2 . Use an idempotency key for every payment. (Unique transaction ref), Process payment only once even if customer confirm twice

QN 3. Paylink should reconcile its records wit the provider, verify the transaction using its unique payment ref, then update payment status to success after confirmation, credit merchant account, Notify cstomer and  merchant

QN 4. keep record of every successfull transaction and maintain the transaction ledger for each shop.
      Generate daily reconciliation reports and keep the audit logs


      PART D

  QN 1. Transaction amount
        Customer's transaction history
        Number of transaction made within a short time
        Familiar recipients ( so that we can know the new receipents when come across)

  QN 2. No we shouldnt trust the model
        We should check precision, recall and the false positive rate. And we should test the model using real transaction data

  QN 3.

      The transaction should be temporarily held for review
      The customer should receive notification
      The customer should be allowed to verify their identity
      Human reviewer sould investigate the scenario/case (since Ai said its fraud)
      If transaction is clean, should be approved immediately


      CODE REVIEW

      1. Missing callback authentication
          The callback endpoint may acept unverified payment notification
          Solution: Verify the payment providers signature before accepting callbacks

      2.Duplicate payment processing
        The same sucessfull callback may credit a merchant more than once
        Solution: Use unique transaction refs and idempotency checks

      3. Incorrect updates on balances
          Updating a merhant balance directly can cause incrrect balance when multiple payments happen simultaneously
          Solution: Use database transactions 

      4.Hardcoded sensitive info
         Secret key shouldnt be hardcoded
         Solution: Store keys in secure .env files and restrict access

      5. No error handling
          Databasa failures could leave payment and merchant balances inconsistent
          Solution: Use database transactions, rollbacks on failure and logging

      
