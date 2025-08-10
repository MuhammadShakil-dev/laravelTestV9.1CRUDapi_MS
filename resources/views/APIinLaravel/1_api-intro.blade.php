@extends('layouts.master')
@section('content')

  <br><br><br>
  <!-- Fonts -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
           
  <div class="jumbotron text-center">
    <div class="row">
      <div class="col-sm-6"> 
       <h1>What is Web Services</h1>
       <p> Web Service - service available over the web<br>Web Service - service available over the internet
       </p> 
       <p> </p>
    </div>
    <div class="col-sm-6"> 
     <h1>What is API</h1>
     <p> Application programming interface<br></p> 
     <p>An API for a website is code that allows two software programs to communicate with each other. The API spells out the proper way for a developer to write a program requesting services from an operating system or other application.</p>
    </div>

   
    </div>    
</div>
  
<div class="container">
  <div class="row">

    <div class="col-sm-12">
      <h3>Web Services</h3>        
      <p>Different books and different organizations provide different definitions to Web Services. Some of them are listed here.</p>
      <ul>
      <li><p>The term Web service (WS) is either:
      a service offered by an electronic device to another electronic device, communicating with each other via the World Wide Web, or <br>
      a server running on a computer, listening for requests at site <br>
      In a Web service a Web technology such as HTTP is used for transferring machine-readable file formats such as XML and JSON. <b style="color:green;"> From Wikipedia</b> </p></li>

      <li><p>There is more than one way to answer, “What is a web service?” But, essentially, web services include any software, application, or cloud technology that provides standardized web protocols (HTTP or HTTPS) to interoperate, communicate, and exchange data messaging – usually XML (Extensible Markup Language) – throughout the internet</p></li>

      <li><p>A web service is any piece of software that makes itself available over the internet and uses a standardized XML messaging system. XML is used to encode all communications to a web service. For example, a client invokes a web service by sending an XML message, then waits for a corresponding XML response. As all communication is in XML, web services are not tied to any one operating system or programming language—Java can talk with Perl; Windows applications can talk with Unix applications.</p></li>

      <li><p>A web service is a collection of open protocols and standards used for exchanging data between applications or systems. Software applications written in various programming languages and running on various platforms can use web services to exchange data over computer networks like the Internet in a manner similar to inter-process communication on a single computer. This interoperability (e.g., between Java and Python, or Windows and Linux applications) is due to the use of open standards.</p></li>

      <p><li> A web service is a generic term for an interoperable machine-to-machine software function that is hosted at a network addressable location. <b style="color:green;"> IBM</b> </p></li>

     </ul>

    </div>

 <!--    <div class="col-sm-3">
      <h3>Difference Between Web Services and APIs?</h3>        
      <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit...</p>
      <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris...</p>
    </div> -->
  </div>
<hr style="color: green;">
  <div class="row">
     <div class="col-sm-12">
       <h3>RESTful web service</h3>
       <p>A ,RESTFUL API also referred to as a RESTful web service</p>
      
       <p><b>REST</b> or <b>Representational State Transfer</b> is one of the popular architectural style used to develop web services. This style of architecture contains constraints or rules to design web services which can be accessed from external apps or web applications.</p>

       <p>Restful Web Services is a lightweight, maintainable, and scalable service that is built on the REST architecture. Restful Web Service, expose API from your application in a secure, uniform, stateless manner to the calling client. The calling client can perform predefined operations using the Restful service. The underlying protocol for REST is HTTP. REST stands for REpresentational State Transfer.</p>

       <p>The key elements of a RESTful implementation are as follows: <br>
        <ol>
         <li><b>Resources –</b> The first key element is the resource itself. Let assume that a web application on a server has records of several employees. Let’s assume the URL of the web application is <b>http://demo.mysite.com.</b> Now in order to access an employee record resource via REST services, one can issue the command <b>http://demo.mysite.com/employee/1</b> – This command tells the web server to please provide the details of the employee whose employee number is 1.
         </li>

         <li><b>Request Verbs –</b> These describe what you want to do with the resource. A browser issues a GET verb to instruct the endpoint it wants to get data. However, there are many other verbs available including things like POST, PUT, and DELETE. So in the case of the example <b>http://demo.mysite.com/employee/1</b> , the web browser is actually issuing a GET Verb because it wants to get the details of the employee record.
         </li>
         <li><b>Request Headers –</b> These are additional instructions sent with the request. These might define the type of response required or the authorization details.
          </li>
         <li><b>Request Body –</b> Data is sent with the request. Data is normally sent in the request when a POST request is made to the REST web services. In a POST call, the client actually tells the REST web services that it wants to add a resource to the server. Hence, the request body would have the details of the resource which is required to be added to the server.
          </li>
         <li><b>Response Body –</b> This is the main body of the response. So in our RESTful API example, if we were to query the web server via the request <b>http://demo.mysite.com/employee/1</b> , the web server might return an XML document with all the details of the employee in the Response Body.
          </li>
         <li><b>Response Status codes –</b> These codes are the general codes which are returned along with the response from the web server. An example is the code 200 which is normally returned if there is no error when returning a response to the client.
         </li>
        </ol> 
       </p>
       <p>
         <h3>Restful Methods</h3>

         Let’s assume that we have a RESTful web service is defined at the location. http://demo.4DTech.com/employee . When the client makes any request to this web service, it can specify any of the normal HTTP verbs of GET, POST, DELETE and PUT. Below is what would happen If the respective verbs were sent by the client.
        <ol>
        <li> <b>POST –</b> This would be used to create a new employee using the RESTful web service</li>
         <li><b>GET –</b> This would be used to get a list of all employee using the RESTful web service</li>
         <li><b>PUT –</b> This would be used to update all employee using the RESTful web service</li>
         <li><b>DELETE –</b> This would be used to delete all employee using the RESTful services</li>
        </ol>
         Let’s take a look from a perspective of just a single record. Let’s say there was an employee record with the employee number of 1.
         <br>
         <p>
          <ul>The following actions would have their respective meanings.</ul>
           <ol>
           <li><b>POST –</b> This would not be applicable since we are fetching data of employee 1 which is already created.</li>
           <li><b>GET –</b> This would be used to get the details of the employee with Employee no as 1 using the RESTful web service</li>
           <li><b>PUT –</b> This would be used to update the details of the employee with Employee no as 1 using the RESTful web service</li>
           <li><b>DELETE –</b> This is used to delete the details of the employee with Employee no as 1</li>
           </ol>
          </p>
       </p>
    </div>

    <div class="col-sm-12">
      <h3>RESTful API</h3>
       <p>A ,RESTFUL API also referred to as a RESTful web service</p>
      <p>RESTful API is an application programinterface(API) 
       that uses HTTP request to GET, PUT,POST,DELETE etc</p>
       <p>A RESTful API -- also referred to as a RESTful web service or REST API -- is based on representational state transfer <b style="color:green;"> (REST)</b>, which is an architectural style and approach to communications often used in <b style="color:green;"> web services</b> development.</p>
    </div>
    
  </div>

  <hr>
  <div class="row">
    
    
    <div class="col-sm-12">
      <h3>Difference Between Web Services and APIs?</h3> 
      <p>
        There you have it: an API is an interface that allows you to build on the data and functionality of another application, while a web service is a network-based resource that fulfills a specific task. Yes, there's overlap between the two: <b>all web services are APIs</b>, but <b>not all APIs are web services</b>.
      </p>
        <hr>
      <div class="text">
        <p><strong>Web Services:</strong> A <strong>Web services</strong> are any bit of services that makes it accessible over the Internet and normalizes its correspondence through XML encoding. A customer conjures web services by sending a solicitation (for the most part as an XML message), and the services send back an XML response. Web services summon communication over a network, with HTTP as the most widely recognized methods for the network between the two frameworks. Web services are equivalent to SOA (Services Oriented Architecture) and fundamentally depend on measures, for example, XML-RPC and SOAP (Simple Object Access Protocol).</p>


        <p><strong>Components:</strong> All the standard web services work using the following components.</p>
          <ul>
            <li>SOAP (Simple Object Access Protocol)</li>
            <li>UDDI (Universal Description, Discovery and Integration)</li>
            <li>WSDL (Web Services Description Language)</li>
          </ul>
          <p><strong>Web APIs:</strong> 
            <strong>API</strong> 
            stands for 
            <strong>Application Programming Interface</strong>. 
            It is a collection of communication conventions and subroutines used by various programs to communicate between them. A developer can utilize different API apparatuses to make its program simpler and less complex. Likewise, an API encourages the developers with a proficient method to build up their product programs. Thus, in simple terms, an API determines how programming segments ought to associate with one another. It is a set of protocols and schedules, and its reactions are returned as JSON or XML in data. APIs can utilize any kind of communication convention and are not restricted similarly as a web service is.
          </p>
          <p><strong>Difference between Web Services and APIs:</strong></p>
          <table width="100%">
            <thead>
              <tr>
                <th style="background-color: lightblue;">Web Services</th>
                <th style="background-color:lightblue;">Web API</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Web services are a type of API, which must be accessed through a network connection.</td>
                <td>APIs are application interfaces, implying that one application can communicate with another application in a standardized manner.</td>
              </tr>
              <tr>
                <td>Web service is used for REST, SOAP and XML-RPC for communication.</td>
                <td>API is used for any style of communication.</td>
              </tr>
              <tr>
                <td>All Web services are APIs.</td>
                <td>APIs are not web services.</td>
              </tr>
              <tr>
                <td>It doesn’t have lightweight design, needs a SOAP convention to send or receive data over the system.</td>
                <td>It has a light-weight architecture furthermore, useful for gadgets which have constrained transmission capacity like smart phones.</td>
              </tr>
              <tr>
                <td>It provides supports only for the HTTP protocol.</td>
                <td>It provides support for the HTTP/s protocol: URL Request/Response Headers, and so on.</td>
              </tr>
              <tr>
                <td>It is not open source, however, can be devoured by any customer that comprehends xml.</td>
                <td>It is an open source and also ships with .NET framework.</td>
              </tr>
              <tr>
                <td>Web service supports only XML.</td>
                <td>API supports XML and JSON.</td>
              </tr>
              <tr>
                <td>Web Services can be hosted on IIS.</td>
                <td>Web API can be hosted only on IIS and self.</td>
              </tr>
            </tbody>
          </table>
     </div>
   </div>
 </div> 

     <hr>
    </div>
  </div>
</div>


@endsection