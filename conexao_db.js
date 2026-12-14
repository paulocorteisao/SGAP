const Sequelize = require("sequelize");

const sequelize = new Sequelize("projecto_db", "root", "Mario@123", {
    host: "localhost",
    dialect: "mysql"
})

sequelize.authenticate().then( function(){
    console.log("Conexão com base de dados foi feita")
}).catch(function(erro){
    console.log("Conexão com base de dados não feita! Erro: "+erro)
})

module.exports = {
    Sequelize: Sequelize,
    sequelize: sequelize
}