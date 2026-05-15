# Goal

An email marketing platform for teams.
The vision for this platform is that an admin or a user with such permission can create mails (subject and body) and set the smtp details for sending the mail then staffs (also called users) can just login to this platform and select clients then select the mail and click send to send them to the selected clients.

<br>

# Technologies

1) Laravel
2) PHP
3) MySQL
4) Tailwind
5) Blade

<br>

# How It Works

- There is an admin user which has all access and permissions in the app
- Admin user can create other users and assign them access or different permissions in the application
- Users login to the software and should meet an overview page for their own records done to the database e.g Number of Clients they have added or have access to, Number of Clients they have sent a mail to, Number of mails they have created or have access to, Their pogress level and all that statistics stuff on the homepage.
- Users should be able to import clients by uploading a CSV or Excel Spreadsheet containing clients details on each column e.g Name, Email, Website, Phone Number, etc.
- Users should be able to add clients through forms also.
- Users can select rows of clients using checkbox, select a mail from the list of mails available to the user, and run a send action on them. 
- The send action will send the selected mail to all of the clients selected.
- There should be a way to add an email SMTP for sending mails (should be limited to if the user has that permission assigned by admin)
- There should be a way to select an email SMTP different from default for sending mails (should be limited to if the user has that permission assigned by admin)
- There should be a way to add a mail too (should be limited to if the user has that permission assigned by admin)
- There should be a full profile for users 
- Admin should be able to see activity logs of what every user does on the platform
- Admin should be able to see achievments of each user so far.
- Admin can add email SMTP, set email SMTP for all users, view users, view users profiles, add mails, set mails.
- There should be an HTML rich editor for creating mails and a way to preview it too.
- Users should be able to preview the mails they send.
- There should be a ticketing system for users to report issues or make comments to be attended to by admin or a user assigned with the permission by admin.

<br>

# Notes

1) The clients details should be nullable as much as possible because some csv for some niche of clients will differ from others.
2) There should be CRUD.
3) There should be progress level while sending mails and mails not successfully sent should be repoerted properly.
4) The platform should have animations and spinners and all of that.
5) It should have a SAAS theme. Should be professional and high quality.
6) It should be mobile friendly.
7) It should have light and dark mode.
8) The platform name, brand colors, and every branded thing should be configurable cause this solution could be sold to many companies. The platform should be easy to customize as much as possible.
9) Use the company name as "Cyberdeals" for this.
10) Do not use Jobs or Queues.