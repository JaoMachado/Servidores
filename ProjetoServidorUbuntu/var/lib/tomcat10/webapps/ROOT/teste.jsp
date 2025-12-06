<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"%>
<%@ page import="java.sql.*" %>
<!DOCTYPE html>
<html>
<head>
    <title>Sistemas Distribuídos - Java JSP</title>
    <style>
        body { font-family: sans-serif; background-color: #e8eff5; text-align: center; padding: 50px; }
        table { margin: 0 auto; border-collapse: collapse; width: 80%; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #007bff; color: white; } /* Azul para diferenciar do PHP */
        h1 { color: #0056b3; }
    </style>
</head>
<body>
    <h1>Painel de Monitoramento (Java JSP + Tomcat)</h1>
    <h3>Status dos Serviços do Servidor</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Serviço</th>
            <th>Status</th>
            <th>Data do Registro</th>
        </tr>
        <%
        Connection conn = null;
        Statement stmt = null;
        ResultSet rs = null;
        try {
            // Carrega o Driver que instalamos no Passo 1
            Class.forName("org.mariadb.jdbc.Driver");
            // Conecta usando o usuário irado
            conn = DriverManager.getConnection("jdbc:mariadb://localhost:3306/ServerBanco", "irado", "irados");
            stmt = conn.createStatement();
            rs = stmt.executeQuery("SELECT * FROM logs_sistema");

            while(rs.next()){
        %>
            <tr>
                <td><%= rs.getInt("id") %></td>
                <td><%= rs.getString("servico") %></td>
                <td><%= rs.getString("status_msg") %></td>
                <td><%= rs.getTimestamp("data_registro") %></td>
            </tr>
        <%
            }
        } catch(Exception e) {
            out.println("<tr><td colspan='4'>Erro: " + e.getMessage() + "</td></tr>");
        } finally {
            if(rs != null) rs.close();
            if(stmt != null) stmt.close();
            if(conn != null) conn.close();
        }
        %>
    </table>
</body>
</html>
