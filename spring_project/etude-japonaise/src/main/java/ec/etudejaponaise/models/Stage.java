package ec.etudejaponaise.models;

import java.io.Serializable;
import java.time.LocalDate;

import javax.persistence.Column;
import javax.persistence.Entity;
import javax.persistence.GeneratedValue;
import javax.persistence.GenerationType;
import javax.persistence.Id;
import javax.validation.constraints.FutureOrPresent;
import javax.validation.constraints.NotNull;

import lombok.AllArgsConstructor;
import lombok.Data;
import lombok.NoArgsConstructor;

@Data
@NoArgsConstructor
@AllArgsConstructor
@Entity
public class Stage implements Serializable {

	private static final long serialVersionUID = 1L;
	
	@Id @GeneratedValue(strategy = GenerationType.IDENTITY)
	private Long id;
	
	//TODO Ajouter des valeurs par défaut
	@Column(nullable = false) @NotNull
	private String title;
	private String subtitle;
	
	@Column(nullable = false) @NotNull
	private String description;
	private String address;
	private String speaker;
	@FutureOrPresent
	private LocalDate dateFrom;
	@FutureOrPresent
	private LocalDate dateTo;
	private String schedule;	
	private String picture;
	private String pictureName;
	private String link; // external link
	private String program; // *.pdf
	private String pricing;
	private String infoComp;
}
